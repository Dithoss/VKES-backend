<?php

namespace App\Resources\Team;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TeamPaginateResource extends ResourceCollection
{
    protected $pagination;

    public function __construct($resource, $pagination = null)
    {
        parent::__construct($resource);
        $this->pagination = $pagination;
    }

    /**
     * Transform the resource collection into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => TeamResource::collection($this->collection), // fix bug resolve tidak ada
            'paginate' => $this->pagination, // fix bug return column pagination -> paginate
        ];
    }
}
