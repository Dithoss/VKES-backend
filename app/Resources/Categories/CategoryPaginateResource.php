<?php

namespace App\Resources\Categories;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Resources\Categories\CategoryResource;

class CategoryPaginateResource extends ResourceCollection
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
            'data' => CategoryResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}