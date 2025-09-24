<?php

namespace App\Resources\Service;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Resources\Service\ServiceInformationResource;

class ServiceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'description'  => $this->description,
            'image'        => $this->image ? asset('storage/' . $this->image) : null,
            'published'    => $this->published,
            'published_at' => $this->when($this->published_at, $this->published_at ? $this->published_at : null),
            'created_at'   => $this->created_at,
            'updated_at'   => $this->updated_at,
            'deleted_at'   => $this->when($this->deleted_at, $this->deleted_at ? $this->deleted_at : null),

            'informations' => ServiceInformationResource::collection(
                $this->whenLoaded('informations')
            ),
        ];
    }
}
