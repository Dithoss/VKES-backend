<?php

namespace App\Resources\Products;

use Illuminate\Http\Request;
use App\Resources\Products\ProductsResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductsPaginateResource extends ResourceCollection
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
            'data' => ProductsResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}