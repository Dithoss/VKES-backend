<?php

namespace App\Repositories;

use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireOption;
use App\Repositories\Interfaces\QuestionnaireAnswerRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class QuestionnaireAnswerRepository implements QuestionnaireAnswerRepositoryInterface
{
    public function submitAnswers(string $healthCheckId, array $answers): array
    {
        $saved = [];

        foreach ($answers as $ans) {
            $option = QuestionnaireOption::findOrFail($ans['selected_option_id']);

            $saved[] = QuestionnaireAnswer::updateOrCreate(
                [
                    'health_check_id' => $healthCheckId,
                    'questionnaire_id' => $ans['questionnaire_id'],
                ],
                [
                    'selected_option_id' => $option->id,
                    'points_earned' => $option->points,
                ]
            );
        }

        return $saved;
    }

    public function findByHealthCheckId(string $healthCheckId): Collection
    {
        return QuestionnaireAnswer::with(['questionnaire', 'selectedOption'])
            ->where('health_check_id', $healthCheckId)
            ->get();
    }

    public function getTotalScore(string $healthCheckId): int
    {
        return QuestionnaireAnswer::where('health_check_id', $healthCheckId)
            ->sum('points_earned');
    }

    public function getAnswerByQuestionId(string $healthCheckId, string $questionId): ?QuestionnaireAnswer
    {
        return QuestionnaireAnswer::where('health_check_id', $healthCheckId)
            ->where('questionnaire_id', $questionId)
            ->with(['questionnaire', 'selectedOption'])
            ->first();
    }
}
