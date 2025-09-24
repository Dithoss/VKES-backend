<?php

namespace App\Resources\TrainingRegister;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainingStatResource extends JsonResource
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
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'total_participants' => $this->training_registers_count ?? 0,
        ];
    }
}
