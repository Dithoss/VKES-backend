<?php

namespace App\Repositories\ProfileWebsite;

use App\Traits\Filterable;
use Illuminate\Support\Arr;
use App\Models\ProfileWebsite;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Interfaces\ProfileWebsite\ProfileWebsiteInterface;

class ProfileWebsiteRepository extends BaseRepository implements ProfileWebsiteInterface
{
    public function __construct(ProfileWebsite $model)
    {
        $this->model = $model;
    }

    public function getFirst()
    {
       return $this->model->first();
    }

    public function update(mixed $id, array $data): mixed
    {
        $item = $this->show($id);
        $item->update($data);

        return $item; // return object, bukan boolean
    }

    public function exists(){
        return $this->model->exists();
    }

    
}
