<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Helpers\QueryFilterHelper;
use Illuminate\Database\Eloquent\Builder;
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

    protected function baseQuery(array $params = []): Builder
    {
        $query = $this->model->newQuery();
        $searchColumns = ['name'];

        QueryFilterHelper::applyFilters($query, $params, $searchColumns);

        if (!empty($params['letter'])) {
            $letter = strtoupper($params['letter']);
            if (strlen($letter) === 1 && ctype_alpha($letter)) {
                $query->where('name', 'like', $letter . '%');
            }
        }

        if (!empty($params['starts_with'])) {
            $letter = strtoupper($params['starts_with']);
            if (strlen($letter) === 1 && ctype_alpha($letter)) {
                $query->where('name', 'like', $letter . '%');
            }
        }

        if (isset($params['name_length'])) {
            $length = (int) $params['name_length'];
            if ($length > 0) {
                $query->whereRaw('LENGTH(name) = ?', [$length]);
            }
        }

        return $query;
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
        $query = $this->baseQuery($params);
        QueryFilterHelper::applySorting($query, $params, 'created_at', 'desc');

        $perPage = (int) Arr::get($params, 'per_page', 15);

        return $query->paginate($perPage);
    }
    public function getAllWithTrash(array $params = []): LengthAwarePaginator
    {
        $query = $this->baseQuery($params);
        
        if (!empty($params['include_trashed'])) {
            $query->withTrashed();
        } elseif (!empty($params['only_trashed'])) {
            $query->onlyTrashed();
        }

        QueryFilterHelper::applySorting($query, $params, 'created_at', 'desc');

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
        $query = $this->model->onlyTrashed();
        $searchColumns = ['name'];

            QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters, 'deleted_at', 'desc');

        $perPage = (int) Arr::get($filters, 'per_page', 15);

        return $query->paginate($perPage);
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