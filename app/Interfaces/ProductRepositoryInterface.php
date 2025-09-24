<?php

namespace App\Interfaces;

use App\Interfaces\Eloquent\GetAllnterface;
use App\Interfaces\Eloquent\PaginateInterface;
use App\Interfaces\Eloquent\RestoreInterface;
use App\Models\Product;

interface ProductRepositoryInterface extends BaseInterface, GetAllnterface, PaginateInterface, RestoreInterface
{
    public function getById(string $id): ?Product;
    public function getAllProducts(array $filters = [], int $perPage = 15);
    public function getWithFilters(array $filters = []);
    public function forceDelete(mixed $id);
    public function getTrashed(int $perPage = 15);
    public function search(?string $search, int $perPage = 15, string $sortBy = 'title',string $direction = 'asc');
}
