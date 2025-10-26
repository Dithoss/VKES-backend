<?php

namespace App\Resources\Training;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainingDetailStatsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'training_id' => $this->id,
            'training_name' => $this->name,
            'description' => $this->description,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'participant_name' => $this->whenLoaded('trainingRegisters', function () {
                return $this->trainingRegisters->pluck('name')->filter()->values();
            }),
        ];
    }
}
