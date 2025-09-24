<?php
namespace App\Repositories\Interfaces;

use App\Models\QuestionnaireAnswer;
use Illuminate\Database\Eloquent\Collection;

interface QuestionnaireAnswerRepositoryInterface
{
    public function findByHealthCheckId(string $healthCheckId): Collection;
    public function submitAnswers(string $healthCheckId, array $answers): array;
    public function getTotalScore(string $healthCheckId): int;
    public function getAnswerByQuestionId(string $healthCheckId, string $questionId): ?QuestionnaireAnswer;
}
