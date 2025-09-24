<?php

namespace App\Resources\Questionnaires;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionnaireAnswerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'questionnaire_id' => $this->questionnaire_id,
            'selected_option_id' => $this->selected_option_id,
            'points_earned' => $this->points_earned,
            'questionnaire' => new QuestionnaireResource($this->whenLoaded('questionnaire')),
            'selected_option' => new QuestionnaireOptionResource($this->whenLoaded('selectedOption')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];
    }
}