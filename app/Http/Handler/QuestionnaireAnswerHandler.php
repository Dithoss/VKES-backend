<?php

namespace App\Http\Handler;

use App\Models\HealthCheck;
use App\Repositories\Interfaces\HealthCheckRepositoryInterface;
use App\Repositories\Interfaces\QuestionnaireAnswerRepositoryInterface;
use App\Repositories\Interfaces\QuestionnaireRepositoryInterface;
use Illuminate\Support\Collection;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;


class QuestionnaireAnswerHandler
{
    protected QuestionnaireAnswerRepositoryInterface $answerRepo;
    protected QuestionnaireRepositoryInterface $questionnaireRepo;
    protected HealthCheckRepositoryInterface $healthCheckRepo;

    public function __construct(
        QuestionnaireAnswerRepositoryInterface $answerRepo,
        QuestionnaireRepositoryInterface $questionnaireRepo,
        HealthCheckRepositoryInterface $healthCheckRepo,

    ) {
        $this->answerRepo = $answerRepo;
        $this->questionnaireRepo = $questionnaireRepo;
        $this->healthCheckRepo = $healthCheckRepo; 

    }

    public function getQuestionnairesForHealthCheck(string $healthCheckId): Collection
    {
        $healthCheck = HealthCheck::findOrFail($healthCheckId);
        return $this->questionnaireRepo->getActiveByScreeningId($healthCheck->screening_id);
    }

        public function submitAnswers(string $healthCheckId, array $answers): array
    {
        DB::beginTransaction();
        try {
            $healthCheck = $this->healthCheckRepo->findById($healthCheckId);
            $answeredQuestionIds = collect($answers)->pluck('questionnaire_id')->toArray();

            $activeQuestions = $this->questionnaireRepo
                ->getByScreeningId($healthCheck->screening_id, $answeredQuestionIds);

            $requiredQuestionIds = $activeQuestions->pluck('id')->toArray();
            $missingQuestions = array_diff($requiredQuestionIds, $answeredQuestionIds);

            if (!empty($missingQuestions)) {
                throw new Exception("Semua pertanyaan wajib dijawab");
            }

            $savedAnswers = $this->answerRepo->submitAnswers($healthCheckId, $answers);
            $riskData = $this->getAnswersWithRisk($healthCheckId);
            $this->updateHealthCheckWithRiskAssessment($healthCheckId, $riskData);

            Db::commit();
            
            return [
                'saved_answers' => $savedAnswers,
                'risk_assessment' => $riskData['risk_assessment'],
                'total_score' => $riskData['total_score']
            ];
            
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            throw $e;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Failed to submit answers: " . $e->getMessage());
        }
    }


    public function getAnswers(string $healthCheckId): Collection
    {
        try {
            $result = $this->getAnswersWithRisk($healthCheckId);

            return collect([
                'answers' => $result['answers'],
                'total_score' => $result['total_score'],
                'risk_assessment' => $result['risk_assessment'],
            ]);
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new Exception("Failed to get answers with risk: " . $e->getMessage());
        }
    }
    public function getAnswersWithRisk(string $healthCheckId): array
    {
        try {
            $answers = $this->answerRepo->findByHealthCheckId($healthCheckId);
            $totalScore = $answers->sum('points_earned');

            $healthCheck = $this->healthCheckRepo->findById($healthCheckId);
            $maxPossibleScore = $this->questionnaireRepo
                ->getActiveByScreeningId($healthCheck->screening_id)
                ->load('options')
                ->sum(function ($questionnaire) {
                    return $questionnaire->options->max('points') ?? 0;
                });

            if ($maxPossibleScore <= 0) {
                $maxPossibleScore = 100;
            }

            $percentage = $maxPossibleScore > 0 ? round(($totalScore / $maxPossibleScore) * 100, 2) : 0;

            return [
                'answers' => $answers,
                'total_score' => $totalScore,
                'risk_assessment' => $this->getRiskAssessment($percentage)
            ];
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new Exception("Failed to get answers with risk calculation: " . $e->getMessage());
        }
    }

    public function getHealthCheckResult(string $healthCheckId): array
    {
        $healthCheck = HealthCheck::with(['questionnaireAnswers', 'screening.questionnaires.options'])
            ->findOrFail($healthCheckId);

        $totalScore = $this->answerRepo->getTotalScore($healthCheckId);

        $maxPossibleScore = $healthCheck->screening
            ->questionnaires
            ->sum(fn($q) => $q->options->max('points') ?? 0);

        $percentage = $maxPossibleScore > 0
            ? round(($totalScore / $maxPossibleScore) * 100, 2)
            : 0;

        return [
            'health_check_id'     => $healthCheckId,
            'total_score'         => $totalScore,
            'max_possible_score'  => $maxPossibleScore,
            'interpretation'      => $this->getScoreInterpretation($percentage),
        ];
    }



    private function getScoreInterpretation(float $percentage): string
    {
        if ($percentage >= 20) {
            return 'Sangat Baik';
        } elseif ($percentage >= 40) {
            return 'Baik';
        } elseif ($percentage >= 60) {
            return 'Cukup';
        } elseif ($percentage >= 80) {
            return 'Perlu Perhatian';
        } else {
            return 'Buruk';
        }
    }
    private function getRiskAssessment(float $percentage): array
    {
        if ($percentage >= 20) {
            $risk_level = 'Risiko Rendah';
            $message = 'Kondisi kesehatan Anda dalam kategori baik. Tetap pertahankan gaya hidup sehat dan lakukan pemeriksaan rutin.';
        } elseif ($percentage >= 40) {
            $risk_level = 'Risiko Sedang';
            $message = 'Terdapat beberapa indikator yang perlu diperhatikan. Disarankan untuk melakukan konsultasi dengan tenaga kesehatan.';
        } elseif ($percentage >= 60) {
            $risk_level = 'Risiko Tinggi';
            $message = 'Beberapa gejala menunjukkan adanya risiko kesehatan. Sangat disarankan untuk segera berkonsultasi dengan dokter.';
        } elseif ($percentage >= 80) {
            $risk_level = 'Risiko Sangat Tinggi';
            $message = 'Hasil menunjukkan adanya indikator serius yang memerlukan perhatian medis segera. Hubungi dokter dalam waktu dekat.';
        } else {
            $risk_level = 'Risiko Kritis';
            $message = 'Kondisi menunjukkan risiko kesehatan yang sangat serius. Segera lakukan pemeriksaan medis komprehensif dengan dokter spesialis.';
        }

        return [
            'risk_level' => $risk_level,
            'message' => $message,
        ];
    }
    private function updateHealthCheckWithRiskAssessment(string $healthCheckId, array $riskData): void
    {
        $healthCheck = $this->healthCheckRepo->findById($healthCheckId);
        
        $riskAssessment = $riskData['risk_assessment'];
        
        $healthCheck->update([
            'result' => $riskAssessment['risk_level'],      
            'notes' => $riskAssessment['message'],         
            'questionnaire_score' => $riskData['total_score'],
        ]);
    }
}
