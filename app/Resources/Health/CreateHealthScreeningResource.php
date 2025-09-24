<?php
namespace App\Resources\Health;

use App\Resources\Questionnaires\QuestionnaireResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateHealthScreeningResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'image'       => $this->image,

            'questionnaires' => QuestionnaireResource::collection(
                $this->whenLoaded('questionnaires')
            ),

            'created_at'   => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'   => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
