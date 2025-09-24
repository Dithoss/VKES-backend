<?php

namespace App\Interfaces\ProfileWebsite;

use App\Interfaces\BaseInterface;
use App\Interfaces\Eloquent\RestoreInterface;
use App\Interfaces\Eloquent\SoftDeleteInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProfileWebsiteInterface extends BaseInterface
{
    public function getFirst();
    public function exists();
}
