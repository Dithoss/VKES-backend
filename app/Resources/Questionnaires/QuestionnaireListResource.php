<?php

namespace App\Resources\Questionnaires;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionnaireListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if ($this->relationLoaded('questions')) {
            $totalQuestions = $this->questions->count();
        } else {
            $totalQuestions = isset($this->total_questions) ? (int) $this->total_questions : 0;
        }

        if ($this->relationLoaded('responses')) {
            $totalResponses = $this->responses->count();
        } else {
            $totalResponses = isset($this->total_responses) ? (int) $this->total_responses : 0;
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'status_label' => $this->getStatuses()[$this->status] ?? $this->status,
            'created_by' => $this->created_by,
            'total_questions' => $totalQuestions,
            'total_responses' => $totalResponses,
            'has_responses' => $totalResponses > 0,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}