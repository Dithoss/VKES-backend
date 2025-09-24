<?php
namespace App\Repositories;

use App\Models\QuestionnaireResponse;
use App\Repositories\Interfaces\QuestionnaireResponseRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class QuestionnaireResponseRepository implements QuestionnaireResponseRepositoryInterface
{
    protected QuestionnaireResponse $model;

    public function __construct(QuestionnaireResponse $model)
    {
        $this->model = $model;
    }

    protected function baseQuery(array $filters = []): Builder
    {
        $query = $this->model->newQuery()->with(['questionnaire', 'answers']);

        $query->when(
            !empty($filters['questionnaire_id']), 
            fn(Builder $q) => $q->where('questionnaire_id', $filters['questionnaire_id'])
        );

        $query->when(
            !empty($filters['search']), 
            function (Builder $q) use ($filters) {
                $search = trim((string) $filters['search']);
                $q->where('respondent_name', 'LIKE', "%{$search}%");
            }
        );

        $query->when(
            !empty($filters['gender']), 
            fn(Builder $q) => $q->where('gender', $filters['gender'])
        );

        $query->when(
            !empty($filters['date_from']) && !empty($filters['date_to']),
            fn(Builder $q) => $q->whereBetween('submitted_at', [
                $filters['date_from'], 
                $filters['date_to']
            ])
        );

        $query->when(
            !empty($filters['date_from']) && empty($filters['date_to']),
            fn(Builder $q) => $q->whereDate('submitted_at', '>=', $filters['date_from'])
        );

        $query->when(
            empty($filters['date_from']) && !empty($filters['date_to']),
            fn(Builder $q) => $q->whereDate('submitted_at', '<=', $filters['date_to'])
        );

        return $query;
    }

    public function findAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->baseQuery($filters);
        return $query->orderBy('submitted_at', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate($perPage);
    }

    public function store(array $data): QuestionnaireResponse
    {
        return $this->model->query()->create($data);
    }

    public function show(mixed $id): QuestionnaireResponse
    {
        return $this->model->query()
            ->with(['questionnaire', 'answers.question'])
            ->findOrFail($id);
    }

    public function update(string $id, array $data): QuestionnaireResponse
    {
        $response = $this->show($id);
        $response->update($data);
        return $response;
    }

    public function delete(mixed $id): bool
    {
        $response = $this->model->findOrFail($id);
        return (bool) $response->delete();
    }

    public function findByQuestionnaireId(string $questionnaireId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['questionnaire_id'] = $questionnaireId;
        return $this->findAll($filters, $perPage);
    }

    public function getCompletedResponses(string $questionnaireId): Collection
    {
        return $this->model->newQuery()
            ->with(['questionnaire', 'answers'])
            ->where('questionnaire_id', $questionnaireId)
            ->completed()
            ->orderBy('submitted_at', 'desc')
            ->get();
    }

    public function getDraftResponses(string $questionnaireId): Collection
    {
        return $this->model->newQuery()
            ->with(['questionnaire', 'answers'])
            ->where('questionnaire_id', $questionnaireId)
            ->draft()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getStatsByQuestionnaire(string $questionnaireId): array
    {
        $totalResponses = $this->model->where('questionnaire_id', $questionnaireId)->count();
        $completedResponses = $this->model->where('questionnaire_id', $questionnaireId)
            ->completed()->count();
        $draftResponses = $this->model->where('questionnaire_id', $questionnaireId)
            ->draft()->count();
        $uniqueRespondents = $this->model->where('questionnaire_id', $questionnaireId)
            ->completed()
            ->distinct('respondent_name')
            ->count('respondent_name');

        $personalityStats = $this->model->where('questionnaire_id', $questionnaireId)
            ->completed()
            ->whereNotNull('personality_type')
            ->selectRaw('personality_type, COUNT(*) as count')
            ->groupBy('personality_type')
            ->pluck('count', 'personality_type')
            ->toArray();

        $genderStats = $this->model->where('questionnaire_id', $questionnaireId)
            ->completed()
            ->whereNotNull('gender')
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        return [
            'total_responses' => $totalResponses,
            'completed_responses' => $completedResponses,
            'draft_responses' => $draftResponses,
            'unique_respondents' => $uniqueRespondents,
            'completion_rate' => $totalResponses > 0 ? round(($completedResponses / $totalResponses) * 100, 2) : 0,
            'personality_distribution' => $personalityStats,
            'gender_distribution' => $genderStats,
        ];
    }
}