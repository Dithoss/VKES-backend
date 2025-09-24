<?php
namespace App\Repositories;

use App\Models\HealthCheck;
use App\Models\Questionnaire;
use App\Repositories\Interfaces\HealthCheckRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class HealthCheckRepository implements HealthCheckRepositoryInterface
{
    protected HealthCheck $model;

    public function __construct(HealthCheck $model)
    {
        $this->model = $model;
    }

    protected function baseQuery(array $filters = []): Builder
    {
        $query = $this->model->newQuery();

        $query->when(
            !empty($filters['screening_id']),
            fn(Builder $q) => $q->where('screening_id', $filters['screening_id'])
        );

        $query->when(
            !empty($filters['status']),
            fn(Builder $q) => $q->where('status', $filters['status'])
        );

        $query->when(
            !empty($filters['date_from']) && !empty($filters['date_to']),
            fn(Builder $q) => $q->whereBetween('check_date', [
                $filters['date_from'],
                $filters['date_to']
            ])
        );

        $query->when(
            !empty($filters['date_from']) && empty($filters['date_to']),
            fn(Builder $q) => $q->where('check_date', '>=', $filters['date_from'])
        );

        $query->when(
            empty($filters['date_from']) && !empty($filters['date_to']),
            fn(Builder $q) => $q->where('check_date', '<=', $filters['date_to'])
        );

        $query->when(
            !empty($filters['gender']),
            fn(Builder $q) => $q->where('gender', $filters['gender'])
        );

        $query->when(
            !empty($filters['age_range']),
            fn(Builder $q) => $q->where('age_range', $filters['age_range'])
        );

        $query->when(
            !empty($filters['search']),
            function (Builder $q) use ($filters) {
                $search = trim((string) $filters['search']);
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('patient_name', 'LIKE', "%{$search}%")
                        ->orWhere('notes', 'LIKE', "%{$search}%")
                        ->orWhere('result', 'LIKE', "%{$search}%");
                });
            }
        );

        $query->when(
            !empty($filters['screening_name']),
            function (Builder $q) use ($filters) {
                $screeningName = trim((string) $filters['screening_name']);
                $q->whereHas('screening', function ($screeningQuery) use ($screeningName) {
                    $screeningQuery->where('name', 'LIKE', "%{$screeningName}%");
                });
            }
        );

        return $query;
    }
    public function findCompletedByScreening(string $screeningId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('screening_id', $screeningId)
            ->whereHas('questionnaireAnswers') 
            ->with([
                'questionnaireAnswers.questionnaire',
                'questionnaireAnswers.selectedOption'
            ])
            ->orderBy('check_date', 'desc')
            ->paginate($perPage);
    }
    public function getCompletedHealthChecksByScreening(string $screeningId)
    {
        return $this->model
            ->where('screening_id', $screeningId)
            ->whereHas('questionnaireAnswers') 
            ->with(['questionnaireAnswers.questionnaire', 'questionnaireAnswers.selectedOption'])
            ->orderBy('check_date', 'desc')
            ->get();
    }
    public function getSummaryByScreeningPaginated(string $screeningId, int $perPage = 15)
    {
        return $this->model
            ->where('screening_id', $screeningId)
            ->select('patient_name', 'check_date', 'result')
            ->orderBy('check_date', 'desc')
            ->paginate($perPage);
    }
    public function findAllByScreening(string $screeningId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->where('screening_id', $screeningId);
        
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (!empty($filters['patient_name'])) {
            $query->where('patient_name', 'like', '%' . $filters['patient_name'] . '%');
        }
        
        if (!empty($filters['date_from'])) {
            $query->where('check_date', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $query->where('check_date', '<=', $filters['date_to']);
        }
        
        $query->with([
            'screening:id,name',
            'questionnaireAnswers:id,health_check_id,questionnaire_id,selected_option_id,points_earned',
            'questionnaireAnswers.questionnaire:id,question',
            'questionnaireAnswers.selectedOption:id,option_text,points'
        ]);
        
        return $query->orderBy('check_date', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate($perPage);
    }
    public function findCompletedByScreeningFlexible(string $screeningId, int $perPage = 15, bool $completedOnly = false): LengthAwarePaginator
    {
        $query = $this->model->where('screening_id', $screeningId);
        
        if ($completedOnly) {
            $query->whereHas('questionnaireAnswers');
        }
        
        return $query->with([
            'questionnaireAnswers.questionnaire',
            'questionnaireAnswers.selectedOption',
            'screening:id,name'
        ])
        ->orderBy('check_date', 'desc')
        ->paginate($perPage);
    }

    public function getSimpleListByScreening(string $screeningId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('screening_id', $screeningId)
            ->select('id', 'patient_name', 'check_date', 'result', 'created_at')
            ->orderBy('check_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getAllByScreeningSimple(string $screeningId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('screening_id', $screeningId)
            ->select('id', 'patient_name', 'check_date', 'result', 'status', 'created_at')
            ->orderBy('check_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }




    public function findAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->baseQuery($filters);

        if (isset($filters['include_answers']) && $filters['include_answers']) {
            $query->with([
                'questionnaireAnswers:id,health_check_id,questionnaire_id,selected_option_id,points_earned',
                'questionnaireAnswers.questionnaire:id,question',
                'questionnaireAnswers.selectedOption:id,option_text,points'
            ]);
        }

        return $query->orderBy('check_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    private function needsScreeningSearch(string $search): bool
    {
        $screeningKeywords = ['screening', 'test', 'check', 'exam'];
        $searchLower = strtolower($search);

        foreach ($screeningKeywords as $keyword) {
            if (str_contains($searchLower, $keyword)) {
                return true;
            }
        }
        return false;
    }
    public function store(array $data): HealthCheck
    {
        return $this->model->create($data);
    }
    public function show(string $id): HealthCheck
    {
        return $this->findByIdWithDetails($id);
    }
    public function findById(string $id): HealthCheck
    {
        $healthCheck = $this->model->find($id);

        if (!$healthCheck) {
            throw new ModelNotFoundException('Health Check not found');
        }

        return $healthCheck;
    }

    public function getScreeningId(string $identifier): string
    {
        try {
            $healthCheck = $this->findById($identifier);
            return $healthCheck->screening_id;
        } catch (ModelNotFoundException $e) {
            return $identifier;
        }
    }
    public function getHealthCheckStats(array $filters = []): array
    {
        $cacheKey = 'health_stats_' . md5(serialize($filters));

        return cache()->remember($cacheKey, 300, function() use ($filters) {
            $baseQuery = $this->baseQuery($filters);

            $stats = $baseQuery->selectRaw('
                COUNT(*) as total_checks,
                COUNT(CASE WHEN status = ? THEN 1 END) as completed_checks,
                COUNT(CASE WHEN status = ? THEN 1 END) as in_progress_checks,
                COUNT(CASE WHEN status = ? THEN 1 END) as draft_checks,
                AVG(CASE WHEN status = ? THEN questionnaire_score END) as avg_score
            ', [
                HealthCheck::STATUS_COMPLETED,
                HealthCheck::STATUS_IN_PROGRESS,
                HealthCheck::STATUS_DRAFT,
                HealthCheck::STATUS_COMPLETED
            ])->first();

            $genderStats = (clone $baseQuery)->selectRaw('gender, COUNT(*) as count')
                ->groupBy('gender')
                ->pluck('count', 'gender')
                ->toArray();

            $ageStats = (clone $baseQuery)->selectRaw('age_range, COUNT(*) as count')
                ->groupBy('age_range')
                ->pluck('count', 'age_range')
                ->toArray();

            $bmiStats = $this->getBmiDistribution($baseQuery);

            return [
                'total_checks' => $stats->total_checks,
                'completed_checks' => $stats->completed_checks,
                'in_progress_checks' => $stats->in_progress_checks,
                'completion_rate' => $stats->total_checks > 0 ? round(($stats->completed_checks / $stats->total_checks) * 100, 2) : 0,
                'gender_distribution' => $genderStats,
                'age_distribution' => $ageStats,
                'average_questionnaire_score' => round($stats->avg_score ?? 0, 2),
                'bmi_distribution' => $bmiStats
            ];
        });

    }

    public function getByScreeningId(string $screeningId, array $filters = []): Collection
    {
        $filters['screening_id'] = $screeningId;
        return $this->baseQuery($filters)->get();
    }


    public function markAsCompleted(string $id): HealthCheck
    {
        $healthCheck = $this->findById($id);
        $healthCheck->markAsCompleted();
        return $healthCheck->fresh();
    }

    private function getBmiDistribution(Builder $query): array
    {
        $healthChecks = (clone $query)->where('height', '>', 0)
            ->where('weight', '>', 0)
            ->get(['height', 'weight']);

        $bmiCategories = [
            'underweight' => 0,
            'normal' => 0,
            'overweight' => 0,
            'obese' => 0
        ];

        foreach ($healthChecks as $check) {
            $bmi = $check->bmi;
            if ($bmi < 18.5) {
                $bmiCategories['underweight']++;
            } elseif ($bmi < 25) {
                $bmiCategories['normal']++;
            } elseif ($bmi < 30) {
                $bmiCategories['overweight']++;
            } else {
                $bmiCategories['obese']++;
            }
        }

        return $bmiCategories;
    }

    public function getRecentHealthChecks(int $limit = 10): Collection
    {
        return $this->model->with(['screening'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getHealthChecksByDateRange(string $dateFrom, string $dateTo): Collection
    {
        return $this->model->with(['screening'])
            ->whereBetween('check_date', [$dateFrom, $dateTo])
            ->orderBy('check_date', 'asc')
            ->get();
    }

    public function getDailyHealthCheckCounts(string $dateFrom, string $dateTo): array
    {
        return $this->model->selectRaw('DATE(check_date) as date, COUNT(*) as count')
            ->whereBetween('check_date', [$dateFrom, $dateTo])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();
    }
    public function findWithAnswers(string $id): HealthCheck
    {
        return HealthCheck::with('questionnaireAnswers')->findOrFail($id);
    }
        public function findByIdWithDetails(string $id): HealthCheck
    {
        return HealthCheck::with([
            'screening:id,name',
            'questionnaireAnswers:id,health_check_id,questionnaire_id,selected_option_id,points_earned',
            'questionnaireAnswers.questionnaire:id,question',
            'questionnaireAnswers.selectedOption:id,option_text,points'
        ])->findOrFail($id);
    }

    public function getHealthCheckWithRiskAssessment(string $id): array
    {
        $healthCheck = $this->findByIdWithDetails($id);

        $totalScore = $healthCheck->getTotalScore();
        $maxPossibleScore = $this->getMaxPossibleScore($healthCheck->screening_id);
        $percentage = $this->calculatePercentage($totalScore, $maxPossibleScore);
        $riskAssessment = $this->calculateRiskAssessment($percentage);

        return [
            'health_check' => $healthCheck,
            'scores' => [
                'total_score' => $totalScore,
            ],
            'risk_assessment' => $riskAssessment,
            'health_metrics' => [
                'bmi' => $healthCheck->calculateBmi(),
                'bmi_category' => $healthCheck->getBmiCategory(),
                'age_display' => $healthCheck->getFormattedAge(),
                'blood_pressure_display' => $healthCheck->getFormattedBloodPressure(),
            ]
        ];
    }

    private function getMaxPossibleScore(string $screeningId): int
    {
        $maxScore = Questionnaire::where('screening_id', $screeningId)
            ->with('options:questionnaire_id,points')
            ->get()
            ->sum(function ($questionnaire) {
                return $questionnaire->options->max('points') ?? 0;
            });

        return $maxScore ?: 100;
    }

    private function calculatePercentage(int $totalScore, int $maxScore): float
    {
        if ($maxScore <= 0) return 0;
        return round(($totalScore / $maxScore) * 100, 2);
    }

    private function calculateRiskAssessment(float $percentage): array
    {
        $riskLevels = [
            80 => [
                'level' => 'Risiko Rendah',
                'message' => 'Kondisi kesehatan Anda dalam kategori baik. Tetap pertahankan gaya hidup sehat dan lakukan pemeriksaan rutin.',

            ],
            60 => [
                'level' => 'Risiko Sedang',
                'message' => 'Terdapat beberapa indikator yang perlu diperhatikan. Disarankan untuk melakukan konsultasi dengan tenaga kesehatan.',

            ],
            40 => [
                'level' => 'Risiko Tinggi',
                'message' => 'Beberapa gejala menunjukkan adanya risiko kesehatan. Sangat disarankan untuk segera berkonsultasi dengan dokter.',

            ],
            20 => [
                'level' => 'Risiko Sangat Tinggi',
                'message' => 'Hasil menunjukkan adanya indikator serius yang memerlukan perhatian medis segera. Hubungi dokter dalam waktu dekat.',

            ],
            0 => [
                'level' => 'Risiko Kritis',
                'message' => 'Kondisi menunjukkan risiko kesehatan yang sangat serius. Segera lakukan pemeriksaan medis komprehensif dengan dokter spesialis.',

            ]
        ];

        foreach ($riskLevels as $threshold => $riskData) {
            if ($percentage >= $threshold) {
                return [
                    'risk_level' => $riskData['level'],
                    'message' => $riskData['message'],
                ];
            }
        }

        return $riskLevels[0];
    }

    public function updateHealthCheckResult(string $id, array $riskData): HealthCheck
    {
        $healthCheck = $this->findById($id);

        $resultText = sprintf(
            "%s (Skor: %s%%) - %s",
            $riskData['risk_level'],
            $riskData['percentage'],
            $riskData['message']
        );

        $healthCheck->update([
            'questionnaire_score' => $riskData['scores']['total_score'] ?? 0,
            'result' => $resultText,
            'status' => $healthCheck->questionnaireAnswers()->count() > 0
                ? HealthCheck::STATUS_COMPLETED
                : $healthCheck->status
        ]);

        return $healthCheck->fresh();
    }


}
