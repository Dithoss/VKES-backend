<?php
namespace App\Repositories;

use App\Models\Questionnaire;
use App\Models\QuestionnaireOption;
use App\Repositories\Interfaces\QuestionnaireRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class QuestionnaireRepository implements QuestionnaireRepositoryInterface
{
    protected $model;
    protected $optionModel;

    public function __construct(Questionnaire $model, QuestionnaireOption $optionModel)
    {
        $this->model = $model;
        $this->optionModel = $optionModel;
    }
    public function getBaseQueryByScreeningId(string $screeningId): Builder
    {
        return $this->model->newQuery()
            ->where('screening_id', $screeningId)
            ->with('options') 
            ->orderBy('order_number');
    }


    public function findByScreeningId(string $screeningId, array $filters = []): Collection
    {
        $query = $this->model->newQuery()
            ->where('screening_id', $screeningId)
            ->with('options');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where('question', 'like', "%{$search}%");
        }

        return $query->orderBy('order_number')->get();
    }

    public function store(array $data): Questionnaire
    {
        DB::beginTransaction();
        try {
            $questionnaire = $this->model->create([
                'screening_id' => $data['screening_id'],
                'question'     => $data['question'],
                'order_number' => $data['order_number'] 
                    ?? $this->getNextOrderNumber($data['screening_id']),
                'is_active'    => $data['is_active'] ?? true,
            ]);

            if (!empty($data['options']) && is_array($data['options'])) {
                foreach ($data['options'] as $index => $option) {
                    $questionnaire->options()->create([
                        'option_text'  => $option['text'],
                        'points'       => $option['points'] ?? 0,
                        'order_number' => $index + 1,
                    ]);
                }
            }

            DB::commit();

            return $questionnaire->load('options');
        } catch (\Throwable $e) {
            DB::rollBack();

            throw new \RuntimeException(
                "Failed to store questionnaire: " . $e->getMessage(), 
                previous: $e
            );
        }
    }


    
    public function getActiveByScreeningId(string $screeningId, $questionIds = null): Collection
    {
        $query = Questionnaire::where('screening_id', $screeningId);

        if ($questionIds) {
            $query->whereIn('id', $questionIds);
        }

        return $query->get();
    }
        public function getByScreeningId(string $screeningId, array $questionIds = []): Collection
    {
        $query = Questionnaire::where('screening_id', $screeningId);

        if (!empty($questionIds)) {
            $query->whereIn('id', $questionIds);
        }

        return $query->get();
    }

    public function show(string $id): Questionnaire
    {
        $questionnaire = $this->model->with('options')->find($id);

        if (!$questionnaire) {
            throw new ModelNotFoundException('Questionnaire not found');
        }

        return $questionnaire;
    }

    public function update(string $id, array $data): Questionnaire
    {
        DB::beginTransaction();
        try {
            $questionnaire = $this->show($id);

            $questionnaire->update([
                'question' => $data['question'] ?? $questionnaire->question,
                'order_number' => $data['order_number'] ?? $questionnaire->order_number,
                'is_active' => $data['is_active'] ?? $questionnaire->is_active
            ]);

            if (isset($data['options']) && is_array($data['options'])) {
                $questionnaire->options()->delete();

                foreach ($data['options'] as $index => $option) {
                    $questionnaire->options()->create([
                        'option_text' => $option['text'],
                        'points' => $option['points'] ?? 0,
                        'order_number' => $index + 1
                    ]);
                }
            }

            DB::commit();
            return $questionnaire->load('options');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(string $id): bool
    {
        $questionnaire = $this->show($id);
        return (bool) $questionnaire->delete();
    }

    public function findByScreeningAndId(string $screeningId, string $questionnaireId): Questionnaire
    {
        $questionnaire = $this->model->where('screening_id', $screeningId)
            ->where('id', $questionnaireId)
            ->with('options')
            ->first();

        if (!$questionnaire) {
            throw new ModelNotFoundException('Questionnaire not found');
        }

        return $questionnaire;
    }

    public function reorderQuestions(string $screeningId, array $questionsOrder): bool
    {
        DB::beginTransaction();
        try {
            foreach ($questionsOrder as $item) {
                $this->model->where('screening_id', $screeningId)
                    ->where('id', $item['id'])
                    ->update(['order_number' => $item['order_number']]);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function toggleActive(string $id): Questionnaire
    {
        $questionnaire = $this->show($id);
        $questionnaire->update(['is_active' => !$questionnaire->is_active]);

        return $questionnaire->load('options');
    }

    public function getNextOrderNumber(string $screeningId): int
    {
        return $this->model->where('screening_id', $screeningId)->max('order_number') + 1;
    }



    public function getQuestionnaireStats(string $screeningId): array
    {
        $total = $this->model->where('screening_id', $screeningId)->count();
        $active = $this->model->where('screening_id', $screeningId)
            ->where('is_active', true)->count();
        $inactive = $total - $active;

        return [
            'total_questions' => $total,
            'active_questions' => $active,
            'inactive_questions' => $inactive
        ];
    }

    public function getAll(): Collection
    {
        return Questionnaire::all();
    }
}
