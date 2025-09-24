<?php

namespace App\Resources\ProfileWebsite;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ProfileWebsitePaginateResource extends ResourceCollection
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
            'data' => ProfileWebsiteResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}
