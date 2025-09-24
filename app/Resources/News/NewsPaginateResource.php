<?php

namespace App\Resources\News;

use App\Resources\News\NewsResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class NewsPaginateResource extends ResourceCollection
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
            'data' => NewsResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}