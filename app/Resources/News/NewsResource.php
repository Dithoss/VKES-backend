<?php

namespace App\Resources\News;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'author' => $this->user?->name ?? 'Admin',
            'description' => $this->description,
            'image' => $this->image,
            'image_url' => $this->image_url,
            'published' => $this->published,
            'category_id' => $this->category_id,
            'category_name' => $this->category_name,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}