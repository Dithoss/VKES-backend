<?php

namespace App\Resources\TrainingRegister;

use App\Resources\UserResource;
use App\Resources\Training\TrainingResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainingRegisterResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'training' => new TrainingResource($this->whenLoaded('training')),
            'user' => new UserResource($this->whenLoaded('user')),
            'name' => $this->name,
            'email' => $this->email,
            'institute' => $this->institute,
            'phone' => $this->phone,
            'position' => $this->position,
            'status' => $this->status,
            'payment_date' => $this->payment_date,
            'payment_type' => $this->payment_type,
            'payment_method' => $this->payment_method,
            'transaction_id' => $this->transaction_id,
            'created_at' => $this->created_at,
        ];
    }
}
