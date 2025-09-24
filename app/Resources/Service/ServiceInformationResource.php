<?php

namespace App\Resources\Service;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceInformationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'question'  => $this->question,
            'answer'    => $this->answer,
            'created_at'=> $this->created_at,
            'updated_at'=> $this->updated_at,
        ];
    }
}
