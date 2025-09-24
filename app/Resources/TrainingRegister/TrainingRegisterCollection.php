<?php

namespace App\Resources\TrainingRegister;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TrainingRegisterCollection extends ResourceCollection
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
            'data'     => TrainingRegisterResource::collection($this->collection)->toArray($request),
            'paginate' => $this->pagination,
        ];
    }

    public static function withPagination($resource, $pagination = null)
    {
        return new static($resource, $pagination);
    }
}

