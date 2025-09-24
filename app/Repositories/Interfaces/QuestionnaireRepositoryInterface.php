<?php
namespace App\Repositories\Interfaces;

use App\Models\Questionnaire;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface QuestionnaireRepositoryInterface
{
    public function findByScreeningId(string $screeningId, array $filters = []): Collection;
    public function store(array $data): Questionnaire;
    public function show(string $id): Questionnaire;
    public function update(string $id, array $data): Questionnaire;
    public function delete(string $id): bool;
    public function findByScreeningAndId(string $screeningId, string $questionnaireId): Questionnaire;
    public function reorderQuestions(string $screeningId, array $questionsOrder): bool;
    public function toggleActive(string $id): Questionnaire;
    public function getNextOrderNumber(string $screeningId): int;
    public function getActiveByScreeningId(string $screeningId): Collection;
    public function getQuestionnaireStats(string $screeningId): array;
    public function getAll();
    public function getByScreeningId(string $screeningId, array $questionIds = []): Collection;
    public function getBaseQueryByScreeningId(string $screeningId): Builder;

}
