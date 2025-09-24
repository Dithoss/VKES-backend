<?php
namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\BaseRepositoryInterface;
use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;
interface CategoryRepositoryInterface extends BaseRepositoryInterface
{
    public function getAll(array $params = []): mixed;   
    public function findById(mixed $id): ?Category;
    public function findBySlug(string $slug):mixed ;
    public function forceDelete(mixed $id): bool ;
    public function restore(mixed $id): bool ;
    public function update(mixed $id, array $data): Category;
    public function delete(mixed $id): bool;
    public function store(array $data): Category;
    public function trash(array $filters = []): LengthAwarePaginator;
    public function checkRelations(mixed $id): array;


    
}