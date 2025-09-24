<?php
namespace App\Repositories\Interfaces;

use App\Models\QuestionnaireResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface QuestionnaireResponseRepositoryInterface
{
    public function findAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function store(array $data): QuestionnaireResponse;
    public function show(mixed $id): QuestionnaireResponse;
    public function update(string $id, array $data): QuestionnaireResponse;
    public function delete(mixed $id): bool;
    public function findByQuestionnaireId(string $questionnaireId, array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function getCompletedResponses(string $questionnaireId): Collection;
    public function getDraftResponses(string $questionnaireId): Collection;
    public function getStatsByQuestionnaire(string $questionnaireId): array;
}