<?php

namespace App\Resources\Articles;

use App\Resources\Articles\ArticleResource;
use App\Resources\News\NewsResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ArticlePaginateResource extends ResourceCollection
{
    protected array $paginate;

    public function __construct($resource, $paginate)
    {
        parent::__construct($resource);
        $this->paginate = $paginate;
    }

    public function toArray(Request $request)
    {
        return [
            'data' => ArticleResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}