<?php
namespace App\Repositories\Interfaces;

use App\Models\HealthCheck;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
interface HealthCheckRepositoryInterface
{
    public function findAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function store(array $data): HealthCheck;
    public function show(string $id): HealthCheck;
    public function findById(string $id): HealthCheck;
    public function getHealthCheckStats(array $filters = []): array;
    public function getByScreeningId(string $screeningId, array $filters = []): Collection;
    public function markAsCompleted(string $id): HealthCheck;
    public function findWithAnswers(string $id): HealthCheck; 
    public function getHealthCheckWithRiskAssessment(string $id): array;
    public function findCompletedByScreening(string $screeningId, int $perPage = 15): LengthAwarePaginator;
    public function getCompletedHealthChecksByScreening(string $screeningId);
    public function getSummaryByScreeningPaginated(string $screeningId, int $perPage = 15);
    public function getAllByScreeningSimple(string $screeningId, int $perPage = 15): LengthAwarePaginator;
    public function getSimpleListByScreening(string $screeningId, int $perPage = 15): LengthAwarePaginator;
    public function getScreeningId(string $identifier): string;


}
