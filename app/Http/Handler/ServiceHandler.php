<?php

namespace App\Http\Handler;

use Exception;
use App\Models\Service;
use App\Helpers\UploadHelper;
use Illuminate\Support\Facades\Log;
use App\Repositories\Service\ServiceRepository;

class ServiceHandler
{
    protected ServiceRepository $repository;

    public function __construct(ServiceRepository $repository)
    {
        $this->repository = $repository;
    }

    public function store(array $data)
    {
        if (!empty($data['image'])) {
            $data['image'] = UploadHelper::uploadImage($data['image'], 'services');
        }

        if (isset($data['published']) && $data['published'] == true) {
            $data['published_at'] = now();
        }

        $service = $this->repository->store($data);

        if (!empty($data['informations'])) {
            $this->syncInformations($service, $data['informations']);
        }

        return $service;
    }

    public function update(string $id, array $data)
    {
        $service = $this->repository->show($id);

        if (isset($data['published'])) {
            if ($data['published'] == true && empty($service->published_at)) {
                $data['published_at'] = now();
            } else if ($data['published'] == false) {
                $data['published_at'] = null;
            }
        }

        $oldImage = $service->image ?? null;
        $newImage = null;

        if (!empty($data['image'])) {
            $newImage = UploadHelper::uploadImage($data['image'], 'services');
            $data['image'] = $newImage;
        } else {
            unset($data['image']);
        }

        // sekarang update mengembalikan Model (sesuai Opsi A)
        $service = $this->repository->update($id, $data);

        if (!empty($newImage) && !empty($oldImage) && $oldImage !== $newImage) {
            UploadHelper::deleteFile($oldImage);
        }

        if (!empty($data['informations'])) {
            $this->syncInformations($service, $data['informations']);
        }

        Log::info('after repo update', [
            'value' => $service,
            'type'  => is_object($service) ? get_class($service) : gettype($service),
        ]);

        return $service->refresh(); // aman karena $service adalah Model
    }


    /**
     * Force delete and remove file if any.
     *
     * @param string $id
     * @return void
     */
    public function forceDelete(string $id): void
    {
        // delete file if exists
        $service = $this->repository->findWithTrashed($id);
        if (!empty($service->image)) {
            UploadHelper::deleteFile($service->image);
        }
        $this->repository->forceDelete($id);
    }

    protected function syncInformations(Service $service, array $informations): void
    {
        $existingIds = $service->informations()->pluck('id')->toArray();
        $newIds = collect($informations)->pluck('id')->filter()->toArray();

        // hapus yang tidak ada lagi
        $toDelete = array_diff($existingIds, $newIds);
        if (!empty($toDelete)) {
            $service->informations()->whereIn('id', $toDelete)->delete();
        }

        foreach ($informations as $info) {
            if (isset($info['id'])) {
                $information = $service->informations()->find($info['id']);
                if ($information) {
                    $information->update([
                        'question' => $info['question'],
                        'answer'   => $info['answer'] ?? null,
                    ]);
                }
            } else {
                $service->informations()->create([
                    'question' => $info['question'],
                    'answer'   => $info['answer'] ?? null,
                ]);
            }
        }
    }

    public function handleServiceStats()
    {
        $totalService = $this->repository->getAll();
        $publishedService = $this->repository->getWithFilters(['published' => true]);
        $draftService = $this->repository->getWithFilters(['published' => false]);
        $trashDraft = $this->repository->getTrashed();

        return [
            'total_service' => $totalService->count(),
            'published' => $publishedService->total(),
            'draft' => $draftService->total(),
            'trashed' => $trashDraft->total()
        ];
    }
}
