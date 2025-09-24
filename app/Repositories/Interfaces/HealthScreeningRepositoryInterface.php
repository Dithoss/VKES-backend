<?php
namespace App\Repositories\Interfaces;

use App\Models\HealthScreening;
use Illuminate\Pagination\LengthAwarePaginator;
interface HealthScreeningRepositoryInterface
{
    public function findByIdWithRelations(string $id): HealthScreening;
    public function findAllWithRelations(array $params, int $perPage = 15): LengthAwarePaginator;
    public function findAll(array $filters = [], int $perPage = 15);
    public function findById(int|string $id);
    public function forceDelete(mixed $id): bool ;
    public function restore(mixed $id): bool ;
    public function delete(mixed $id):bool;
    public function getForLanding(array $filters = [], int $perPage = 10): LengthAwarePaginator;
    public function updateOrCreateOption(string $questionnaireId, string $optionId, array $data);
    public function updateOrCreateQuestionnaire(string $screeningId, string $questionnaireId, array $data);
    public function update(string $id, array $data): HealthScreening;
    public function store(array $data): HealthScreening;
    public function trash(array $filters = []): LengthAwarePaginator;
    public function paginate(array $params, int $perPage = 15): LengthAwarePaginator;
    public function paginateForLanding(array $params): LengthAwarePaginator;
    public function findByIdWithRelationsPaginated(string $id, array $params): LengthAwarePaginator;
    public function findBySlug(string $slug): HealthScreening;
    public function getQuestionnaireIdsByScreening(string $screeningId): array;
    public function deleteQuestionnairesByIds(array $ids): int;
    public function getOptionIdsByQuestionnaire(string $questionnaireId): array;
    public function deleteOptionsByIds(array $ids): int;


}
