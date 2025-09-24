<?php

namespace App\Resources\Health;

use Illuminate\Http\Resources\Json\JsonResource;

class HealthCheckListResource extends JsonResource
{
    private $healthMetrics;
    private $scores;
    private $riskAssessment;

    public function __construct($resource, $healthMetrics = [], $scores = [], $riskAssessment = [])
    {
        parent::__construct($resource);
        $this->healthMetrics = $healthMetrics;
        $this->scores = $scores;
        $this->riskAssessment = $riskAssessment;
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'patient_name' => $this->patient_name,
            'gender' => $this->gender,
            'age_range' => $this->age_range,
            'age_display' => $this->healthMetrics['age_display'] ?? $this->getFormattedAge(),
            'screening' => [
                'id' => $this->screening_id,
                'name' => $this->screening->name ?? 'Unknown Screening'
            ],
            'check_date' => $this->check_date->format('Y-m-d'),
            'physical_metrics' => [
                'height' => $this->height ? $this->height . ' cm' : null,
                'weight' => $this->weight ? $this->weight . ' kg' : null,
                'blood_pressure' => $this->healthMetrics['blood_pressure_display'] ?? $this->getFormattedBloodPressure(),
                'bmi' => $this->formatBmi(),
            ],
            'questionnaire_results' => [
                'total_score' => $this->questionnaire_score ?? $this->scores['total_score'] ?? $this->getTotalScore(),
                'risk_level' => $this->result, 
                'recommendation' => $this->notes,
            ],

            'answers' => $this->formatAnswers(),
            'timestamps' => [
                'created_at' => $this->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            ],
        ];
    }

    private function formatBmi(): ?string
    {
        $bmi = $this->healthMetrics['bmi'] ?? $this->calculateBmi();
        $category = $this->healthMetrics['bmi_category'] ?? $this->getBmiCategory();

        return $bmi ? number_format($bmi, 2) . ' (' . $category . ')' : 'Not calculated';
    }

    private function formatAnswers(): array
    {
        return $this->questionnaireAnswers->map(function ($answer) {
            return [
                'id' => $answer->id,
                'question' => $answer->questionnaire->question ?? 'N/A',
                'selected_option' => $answer->selectedOption->option_text ?? 'N/A',
                'points_earned' => $answer->points_earned,
            ];
        })->toArray();
    }
}
