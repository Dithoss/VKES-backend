<?php

namespace App\Interfaces\News;

use App\Interfaces\BaseInterface;
use App\Interfaces\Eloquent\GetAllnterface;
use App\Interfaces\Eloquent\PaginateInterface;
use App\Interfaces\Eloquent\RestoreInterface;

interface NewsInterface extends BaseInterface, GetAllnterface, PaginateInterface, RestoreInterface
{
    public function getAllNews(array $filters = [], int $perPage = 15);
    public function getPublishedNews(int $perPage = 15);
    public function getDraftNews(int $perPage = 15);
    public function publish(mixed $id);
    public function unpublish(mixed $id);
    public function search(string $keyword, int $perPage = 15);
    public function getWithFilters(array $filters = []);
    public function getTrashed(int $perPage = 15);
    public function searchTrashed(string $keyword, int $perPage = 15);
    public function forceDelete(mixed $id);
}