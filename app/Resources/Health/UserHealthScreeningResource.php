<?php
namespace App\Resources\Health;
use App\Resources\Health\HealthCheckResource;
use App\Resources\Questionnaires\QuestionnaireResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserHealthScreeningResource extends JsonResource
{
    public function toArray($request)
    {     
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,
            'image'=> $this->image,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s')
        ];
    }
}