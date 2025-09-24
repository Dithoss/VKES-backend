<?php

namespace App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TransactionPaginateResource extends ResourceCollection
{
    protected $pagination;

    public function __construct($resource, $pagination = null)
    {
        parent::__construct($resource);
        $this->pagination = $pagination;
    }

    public function toArray(Request $request): array
    {
        return [
            'data' => TransactionResource::collection($this->collection),
            'paginate' => $this->pagination,
        ];
    }

    public static function withPagination($resource, $pagination = null)
    {
        return new static($resource, $pagination);
    }
}