<?php

namespace App\Http\Handler;

use App\Events\HealthCheck\HealthScreeningCreated;
use App\Events\HealthCheck\HealthScreeningUpdated;
use App\Helpers\UploadHelper;
use App\Models\HealthScreening;
use App\Models\Questionnaire;
use App\Models\QuestionnaireOption;
use App\Repositories\Interfaces\HealthScreeningRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthScreeningHandler
{
    public function __construct(protected HealthScreeningRepositoryInterface $repo) {}

    public function create(array $data)
    {
        $uploadedPath = null;

        DB::beginTransaction();
        try {
            $uploadedPath = $this->handleImageUpload($data);
            $screening = $this->repo->store($this->prepareData($data));

            if (!empty($data['questionnaires'])) {
                $this->syncQuestionnaires($screening->id, $data['questionnaires']);
            }

            event(new HealthScreeningCreated($screening));
            
            DB::commit();

            return $screening->load(['questionnaires.options']);
        } catch (Throwable $e) {
            DB::rollBack();
            $this->cleanupUploadedFile($uploadedPath);
            throw $e;
        }
    }

    public function update(string $id, array $data)
    {
        $uploadedPath = null;
        $existing = $this->repo->findById($id);
        $oldImage = $existing->image;

        DB::beginTransaction();
        try {
            $uploadedPath = $this->handleImageUpload($data);
            $screening = $this->repo->update($id, $this->prepareData($data, $existing));

            if (!empty($data['questionnaires'])) {
                $this->syncQuestionnaires($screening->id, $data['questionnaires']);
            }

          
            $this->cleanupOldImage($uploadedPath, $oldImage);
            event(new HealthScreeningUpdated($screening));
            DB::commit();
            return $screening->load(['questionnaires.options']);
        } catch (Throwable $e) {
            DB::rollBack();
            $this->cleanupUploadedFile($uploadedPath);
            throw $e;
        }
    }

    private function handleImageUpload(array &$data): ?string
    {
        if (!empty($data['image_file']) && $data['image_file'] instanceof UploadedFile) {
            $path = UploadHelper::uploadImage($data['image_file']);
            $data['image'] = $path;
            unset($data['image_file']);
            return $path;
        }
        return null;
    }

    private function prepareData(array $data, $existing = null): array
    {
        $screeningData = collect($data)->except('questionnaires')->toArray();
        $screeningData['description'] = $data['description'] ?? $existing?->description ?? null;

        return $screeningData;
    }

    private function cleanupUploadedFile(?string $path): void
    {
        if ($path) UploadHelper::deleteFile($path);
    }

    private function cleanupOldImage(?string $newPath, ?string $oldPath): void
    {
        if ($newPath && $oldPath && $newPath !== $oldPath) {
            UploadHelper::deleteFile($oldPath);
        }
    }

    public function syncQuestionnaires(string $screeningId, array $questionnaires): void
    {
        // wrap in transaction so partial updates won't leak
        DB::transaction(function () use ($screeningId, $questionnaires) {
            $existingIds = $this->repo->getQuestionnaireIdsByScreening($screeningId);
            $requestIds = collect($questionnaires)->pluck('id')->filter()->map(fn($v) => (string)$v)->values()->toArray();

            $toDelete = array_values(array_diff($existingIds, $requestIds));
            if (!empty($toDelete)) {
                $this->repo->deleteQuestionnairesByIds($toDelete);
            }

            foreach ($questionnaires as $index => $qData) {
                if (empty($qData['question'])) {
                    continue;
                }

                $orderNumber = $qData['order_number'] ?? ($index + 1);

                $questionnaire = $this->repo->updateOrCreateQuestionnaire($screeningId, $qData['id'] ?? null, [
                    'question' => $qData['question'],
                    'order_number' => $orderNumber,
                ]);

                if (!empty($qData['options']) && is_array($qData['options'])) {
                    $this->syncOptions((string)$questionnaire->id, $qData['options']);
                }
            }
        });
    }
    public function syncOptions(string $questionnaireId, array $options): void
    {
        $existingIds = $this->repo->getOptionIdsByQuestionnaire($questionnaireId);
        $requestIds = collect($options)->pluck('id')->filter()->map(fn($v) => (string)$v)->values()->toArray();

        $toDelete = array_values(array_diff($existingIds, $requestIds));
        if (!empty($toDelete)) {
            $this->repo->deleteOptionsByIds($toDelete);
        }

        foreach ($options as $idx => $oData) {
            if (empty($oData['option_text'])) continue;

            $orderNumber = $oData['order_number'] ?? ($idx + 1);

            $this->repo->updateOrCreateOption(
                $questionnaireId,
                $oData['id'] ?? null,
                [
                    'option_text' => $oData['option_text'],
                    'points' => $oData['points'] ?? 0,
                    'order_number' => $orderNumber,
                ]
            );
        }
    }
}