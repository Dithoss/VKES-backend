<?php

namespace App\Resources\Contact;

use Illuminate\Http\Request;
use App\Resources\Contact\ContactResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ContactPaginateResource extends ResourceCollection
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
            'data' => ContactResource::collection($this->collection),
            'paginate' => $this->paginate,
        ];
    }
}