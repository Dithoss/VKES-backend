<?php

namespace App\Interfaces\Contact;

use App\Interfaces\BaseInterface;
use App\Interfaces\Eloquent\DeleteInterface;
use App\Interfaces\Eloquent\GetAllnterface;
use App\Interfaces\Eloquent\PaginateInterface;
use App\Interfaces\Eloquent\StoreInterface;
use App\Models\Contact;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactInterface extends StoreInterface, DeleteInterface, GetAllnterface, PaginateInterface
{
    public function getAllContacts(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function getContatcById(mixed $id): ?Contact;
    public function searchContacts(string $keyword, int $perPage = 15): LengthAwarePaginator;
    public function getTrashedContacts(int $perPage = 15): LengthAwarePaginator;
}