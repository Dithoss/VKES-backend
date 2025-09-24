<?php

namespace App\Resources\Articles;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use App\Resources\Categories\CategoryResource;
use Illuminate\Support\Facades\URL; 

class ArticleResource extends JsonResource
{
    /** @var string|null $this->image */
    public function toArray($request): array
    {

        return [
            'id' => (string) $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'image' => $this->image,
            'image_url' =>$this->image_url,
            'author' => $this->author,
            'slug' => $this->slug,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'published' => (bool) $this->published,
            'published_at'=> $this->published_at,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
        ];
    }
}