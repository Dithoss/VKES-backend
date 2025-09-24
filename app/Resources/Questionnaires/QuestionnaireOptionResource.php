<?php

namespace App\Resources\Questionnaires;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionnaireOptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'option_text' => $this->option_text,
            'points' => $this->points,
            'order_number' => $this->order_number,
        ];
        
    }
}
