<?php

namespace App\Resources\Health;

use App\Resources\Health\UserHealthScreeningResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
class UserHealthScreeningPaginateResource extends JsonResource
{
    private array $paginationData;

    public function __construct(LengthAwarePaginator $resource, array $paginationData = [])
    {
        parent::__construct($resource);
        $this->paginationData = $paginationData;
    }

    public static function withPagination($resource, array $paginationData = []): self
    {
        return new static($resource, $paginationData);
    }

    public function toArray($request): array
    {
        return [
            'data' => UserHealthScreeningResource::collection($this->resource->items()),
            'pagination' => $this->paginationData
        ];
    }
}