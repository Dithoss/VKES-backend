<?php

namespace App\Repositories;

use App\Models\HealthCheck;
use App\Models\HealthScreening;
use App\Models\Questionnaire;
use App\Models\QuestionnaireOption;
use App\Repositories\Interfaces\HealthScreeningRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HealthScreeningRepository implements HealthScreeningRepositoryInterface
{
    protected $model;

    public function __construct(HealthScreening $model)
    {
        $this->model = $model;
    }

    protected function baseQuery(array $params = []): Builder
    {
        $q = $this->model->newQuery();

        $q->when(!empty($params['search']), function (Builder $query) use ($params) {
            $s = trim((string) $params['search']);
            $query->where(function ($qb) use ($s) {
                $qb->where('name', 'like', "%{$s}%")
                    ->orWhere('slug', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%");
            });
        });


        $q->when(!empty($params['created_from']) && !empty($params['created_to']), function (Builder $query) use ($params) {
            $query->whereBetween('created_at', [$params['created_from'], $params['created_to']]);
        });

        return $q;
    }

    public function paginate(array $params, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->baseQuery($params)
            ->select([
                'id', 'name', 'slug', 'description', 'image', 
                'created_at', 'updated_at'
            ])
            ->with([
                'questionnaires' => function ($q) {
                    $q->select(['id', 'screening_id', 'question', 'order_number'])
                      ->orderBy('order_number');
                },
                'questionnaires.options' => function ($q) {
                    $q->select(['id', 'questionnaire_id', 'option_text', 'points', 'order_number'])
                      ->orderBy('order_number');
                }
            ]);

        $sortBy = $params['sort_by'] ?? 'created_at';
        $sortDir = $params['sort_dir'] ?? 'desc';

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    public function paginateForLanding(array $params): LengthAwarePaginator
    {
        $perPage = (int)($params['per_page'] ?? 10);

        $query = $this->model->select(['id', 'name', 'description', 'image', 'created_at']);
        if (!empty($params['search'])) {
            $query->where('name', 'like', "%{$params['search']}%");
        }

        $sortBy = $params['sort_by'] ?? 'created_at';
        $sortDir = $params['sort_dir'] ?? 'desc';

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    public function findByIdWithRelationsPaginated(string $id, array $params): LengthAwarePaginator
    {
        $perPage = (int)($params['per_page'] ?? 15);

        $query = $this->model->select([
                'id', 'name', 'slug', 'description', 'image', 
                'created_at', 'updated_at'
            ])
            ->with([
                'questionnaires' => function ($q) {
                    $q->select(['id', 'screening_id', 'question', 'order_number'])
                      ->orderBy('order_number');
                },
                'questionnaires.options' => function ($q) {
                    $q->select(['id', 'questionnaire_id', 'option_text', 'points', 'order_number'])
                      ->orderBy('order_number');
                },
                'healthChecks' => function ($q) {
                    $q->select(['id', 'screening_id', 'patient_name', 'check_date', 'total_points'])
                      ->orderBy('check_date', 'desc');
                }
            ])
            ->where('id', $id);

        return $query->paginate($perPage);
    }

     public function findAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->baseQuery($filters);
        
        if (!isset($filters['skip_count']) || !$filters['skip_count']) {
            $query->addSelect([
                'jumlah_orang' => HealthCheck::selectRaw('COUNT(DISTINCT patient_name)')
                    ->whereColumn('health_checks.screening_id', 'health_screenings.id')
            ]);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }
    public function findByIdWithRelations(string $id): HealthScreening
    {
        return HealthScreening::with([
            'questionnaires.options' => fn($q) => $q->orderBy('order_number'),
            'healthChecks' => fn($q) => $q->orderBy('check_date', 'desc'),
        ])->findOrFail($id);
    }

    public function findAllWithRelations(array $params, int $perPage = 15): LengthAwarePaginator
    {
        $query = HealthScreening::with(['questionnaires.options', 'healthChecks']);

        if (!empty($params['search'])) {
            $query->where('name', 'like', "%{$params['search']}%");
        }

        return $query->paginate($perPage);
    }

    public function getForLanding(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = HealthScreening::query()
            ->select(['id', 'name', 'description', 'image', 'created_at']);

        if (!empty($filters['search'])) {
            $query->where('name', 'LIKE', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function store(array $data): HealthScreening
    {
        return $this->model->create($data);
    }

    public function show(mixed $id): HealthScreening
    {
        return $this->model->findOrFail($id);
    }

    public function update(string $id, array $data): HealthScreening
    {
        $model = $this->show($id);
        $model->update($data);

        return $model;
    }

    public function findById(int|string $identifier): HealthScreening
    {
       $query = $this->model->newQuery()
            ->select(['id', 'name', 'slug', 'description', 'image', ])
            ->with([
                'questionnaires' => function ($q) {
                    $q->select(['id', 'screening_id', 'question', 'order_number'])
                      ->orderBy('order_number', 'asc');
                },
                'questionnaires.options' => function ($q) {
                    $q->select(['id', 'questionnaire_id', 'option_text', 'points', 'order_number'])
                      ->orderBy('order_number', 'asc');
                }
            ]);

        if (is_numeric($identifier) || strlen($identifier) === 36) {
            $model = $query->whereKey($identifier)->first();
        } else {
            $model = $query->where('slug', $identifier)->first();
        }

        if (!$model) {
            throw new ModelNotFoundException('Health Screening not found');
        }

        return $model;
    }
    public function findBySlug(string $slug): HealthScreening
    {
        $query = $this->model->newQuery();
        $model = $query->where('slug', $slug)->first();
        if (!$model) {
            throw new ModelNotFoundException('Health Screeening not found');
        }

        return $model;
    }

    public function delete(mixed $id): bool
    {
        $model = $this->model->findOrFail($id);
        return (bool)$model->delete();
    }

    public function forceDelete(mixed $id): bool
    {
        return $this->model->withTrashed()->findOrFail($id)->forceDelete();
    }

    public function restore(mixed $id): bool
    {
        return $this->model->onlyTrashed()->findOrFail($id)->restore();
    }

    public function trash(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->onlyTrashed();
        $query = $this->applyTrashFilters($query, $filters);

        $perPage = (int)Arr::get($filters, 'per_page', 15);

        return $query->orderBy('deleted_at', 'desc')->paginate($perPage);
    }

    protected function applyTrashFilters(Builder $query, array $filters): Builder
    {
        $query->when(!empty($filters['search']), function (Builder $q) use ($filters) {
            $s = trim((string)$filters['search']);
            $q->where(function ($qb) use ($s) {
                $qb->where('name', 'like', "%{$s}%")
                    ->orWhere('slug', 'like', "%{$s}%");
            });
        });

        $query->when(!empty($filters['deleted_from']) && !empty($filters['deleted_to']), function (Builder $q) use ($filters) {
            $q->whereBetween('deleted_at', [$filters['deleted_from'], $filters['deleted_to']]);
        });

        return $query;
    }

    public function getActiveScreenings(): Collection
    {
        return $this->model->select(['id', 'name', 'slug'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

   public function getScreeningStats(string $id): array
    {
        return cache()->remember("screening_stats_{$id}", 600, function () use ($id) {
            $screening = $this->model
                ->select([
                    'id', 
                    'name',
                    DB::raw('(SELECT COUNT(*) FROM health_checks WHERE screening_id = health_screenings.id) as total_health_checks'),
                    DB::raw('(SELECT COUNT(DISTINCT patient_name) FROM health_checks WHERE screening_id = health_screenings.id) as unique_people'),
                    DB::raw('(SELECT COUNT(*) FROM questionnaires WHERE screening_id = health_screenings.id) as total_questions')
                ])
                ->findOrFail($id);

            return [
                'screening' => $screening->only(['id', 'name']),
                'total_health_checks' => $screening->total_health_checks,
                'unique_people' => $screening->unique_people,
                'total_questions' => $screening->total_questions,
            ];
        });
    }

    public function updateOrCreateQuestionnaire(string $screeningId, ?string $questionnaireId, array $data)
    {
        if ($questionnaireId) {
            return Questionnaire::updateOrCreate(
                ['id' => $questionnaireId, 'screening_id' => $screeningId],
                [
                    'question' => $data['question'] ?? '',
                    'order_number' => $data['order_number'] ?? 0,
                ]
            );
        }

        return Questionnaire::create([
            'screening_id' => $screeningId,
            'question' => $data['question'] ?? '',
            'order_number' => $data['order_number'] ?? 0,
        ]);
    }

    public function updateOrCreateOption(string $questionnaireId, ?string $optionId, array $data)
    {
        if ($optionId) {
            return QuestionnaireOption::updateOrCreate(
                ['id' => $optionId, 'questionnaire_id' => $questionnaireId],
                [
                    'option_text' => $data['option_text'] ?? '',
                    'points' => $data['points'] ?? 0,
                    'order_number' => $data['order_number'] ?? 0,
                ]
            );
        }

        return QuestionnaireOption::create([
            'questionnaire_id' => $questionnaireId,
            'option_text' => $data['option_text'] ?? '',
            'points' => $data['points'] ?? 0,
            'order_number' => $data['order_number'] ?? 0,
        ]);
    }

    public function searchByName(string $name, int $limit = 10): Collection
    {
        return $this->model->select(['id', 'name', 'slug'])
            ->where('name', 'like', "%{$name}%")
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    public function getQuestionnaireIdsByScreening(string $screeningId): array
    {
        return Questionnaire::where('screening_id', $screeningId)
            ->pluck('id')
            ->map(fn($id) => (string)$id)
            ->toArray();
    }

    public function deleteQuestionnairesByIds(array $ids): int
    {
        if (empty($ids)) {
            return 0;
        }
        QuestionnaireOption::whereIn('questionnaire_id', $ids)->delete();
        return Questionnaire::whereIn('id', $ids)->delete();
    }

    public function getOptionIdsByQuestionnaire(string $questionnaireId): array
    {
        return QuestionnaireOption::where('questionnaire_id', $questionnaireId)
            ->pluck('id')
            ->map(fn($id) => (string)$id)
            ->toArray();
    }

    public function deleteOptionsByIds(array $ids): int
    {
        if (empty($ids)) {
            return 0;
        }

        return QuestionnaireOption::whereIn('id', $ids)->delete();
    }

}
