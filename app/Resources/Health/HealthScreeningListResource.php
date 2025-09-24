<?php

namespace App\Resources\Health;

use App\Resources\Health\HealthCheckResource;
use App\Resources\Questionnaires\QuestionnaireResource;
use Illuminate\Http\Resources\Json\JsonResource;

class HealthScreeningListResource extends JsonResource
{
    public function toArray($request)
    {

        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'image'=> $this->image
        ];
    }
}
