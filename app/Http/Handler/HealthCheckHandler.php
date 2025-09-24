<?php
namespace App\Http\Handler;

use App\Models\HealthCheck;
use App\Repositories\Interfaces\HealthCheckRepositoryInterface;
use App\Repositories\Interfaces\QuestionnaireAnswerRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Repositories\Interfaces\QuestionnaireRepositoryInterface;

class HealthCheckHandler
{
    public function __construct(
        protected HealthCheckRepositoryInterface $healthCheckRepo,
        protected QuestionnaireAnswerRepositoryInterface $answerRepo,
        protected QuestionnaireRepositoryInterface $questionnaireRepo
        ) {}
        private function getBmiCategory(float $bmi): string
        {
            if ($bmi < 18.5) return 'Underweight';
            if ($bmi < 25) return 'Normal';
            if ($bmi < 30) return 'Overweight';
            return 'Obese';
        }

        private function getHealthWarnings(array $data): array
        {
            $warnings = [];

            $bmi = $data['calculated_bmi'] ?? null;
            if ($bmi && ($bmi < 18.5 || $bmi >= 25)) {
                if ($bmi < 18.5) {
                    $warnings[] = 'BMI Anda termasuk kategori kurus. Konsultasikan dengan ahli gizi.';
                } elseif ($bmi >= 30) {
                    $warnings[] = 'BMI Anda termasuk kategori obesitas. Segera konsultasi dengan dokter.';
                } else {
                    $warnings[] = 'BMI Anda termasuk kategori berat badan berlebih. Pertimbangkan untuk menurunkan berat badan.';
                }
            }

            if (isset($data['blood_pressure'])) {
                if (in_array($data['blood_pressure'], ['94-102', '>102'])) {
                    $warnings[] = 'Tekanan darah Anda tinggi. Segera konsultasi dengan dokter.';
                }
            }

            return $warnings;
        }

        public function create(array $data): HealthCheck
        {
            DB::beginTransaction();
            try {
                $data['check_date'] = $data['check_date'] ?? now()->toDateString();
                $data['questionnaire_score'] = 0;

                $healthCheck = $this->healthCheckRepo->store($data);

                Log::info('Health check created', [
                    'health_check_id' => $healthCheck->id,
                    'patient_name' => $healthCheck->patient_name,
                    'screening_id' => $healthCheck->screening_id
                ]);

                DB::commit();
                return $healthCheck;
            } catch (Exception $e) {
                DB::rollBack();
                throw new Exception("Failed to create health check: " . $e->getMessage());
            }
        }


    public function validateHealthCheckData(array $data): array
    {
        if (isset($data['height']) && isset($data['weight'])) {
            $heightInMeters = $data['height'] / 100;
            $bmi = round($data['weight'] / ($heightInMeters * $heightInMeters), 2);

            $data['calculated_bmi'] = $bmi;
            $data['bmi_category'] = $this->getBmiCategory($bmi);
            $data['health_warnings'] = $this->getHealthWarnings($data);
        }

        return $data;
    }

    public function getAllQuestionnaires()
    {
        return $this->questionnaireRepo->getAll();
    }

}
