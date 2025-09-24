<?php

namespace App\Interfaces;

use App\Interfaces\BaseInterface;
use App\Interfaces\Eloquent\GetAllnterface;
use App\Interfaces\Eloquent\PaginateInterface;
use App\Interfaces\Eloquent\RestoreInterface;

interface TrainingInterface extends BaseInterface, GetAllnterface, PaginateInterface, RestoreInterface
{
    public function search(string $keyword, int $perPage = 15);
    public function getTrashed(int $perPage = 15);
    public function searchTrashed(string $keyword, int $perPage = 15);
    public function forceDelete(mixed $id);
}
