<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class CategoryRepository implements CategoryRepositoryInterface
{
    protected Category $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    protected function isUuid($value): bool
    {
        return Str::isUuid($value);
    }
    

    public function findById(mixed $id): ?Category
    {
        return $this->model->where('id', $id)->firstOrFail();
    }


    public function findBySlug(string $slug): ?Category
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function getAll(array $params = []): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $sortBy = $params['sort_by'] ?? 'created_at';
        $sortDir = $params['sort_dir'] ?? 'desc';
        $query->orderBy($sortBy, $sortDir);

        $perPage = (int) Arr::get($params, 'per_page', 15);

        return $query->paginate($perPage);
    }
    public function store(array $data): Category
    {
        return $this->model->create($data);
    }

    public function update(mixed $id, array $data): Category
    {
        $category = $this->findById($id);
        $category->update($data);
        return $category->fresh();
    }

    public function delete(mixed $id): bool
    {
        $category = $this->findById($id);
        return $category->delete();
    }

    public function forceDelete(mixed $id): bool
    {
        return $this->model->withTrashed()->findOrFail($id)->forceDelete();
    }

    public function restore(mixed $id): bool
    {
        return $this->model->onlyTrashed()->findOrFail($id)->restore();
    }

    public function trash(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) Arr::get($filters, 'per_page', 15);

        return $this->model
            ->onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }
    public function checkRelations(mixed $id): array
    {
        $category = $this->findById($id);
        $relations = [];

        if ($category->articles()->exists()) {
            $relations[] = 'artikel';
        }

        if ($category->news()->exists()) {
            $relations[] = 'berita';
        }

        return $relations;
    }
}
