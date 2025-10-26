<?php

namespace App\Repositories\Service;

use App\Models\Service;
use App\Helpers\QueryFilterHelper;
use App\Repositories\BaseRepository;
use App\Interfaces\Service\ServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * ServiceRepository
 *
 * Extends BaseRepository so common methods are inherited.
 * Implements ServiceInterface for service-specific methods.
 */
class ServiceRepository extends BaseRepository implements ServiceInterface
{
    /**
     * @param Service $model
     */
    public function __construct(Service $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function getWithFilters(array $filters = [], int $perpage = 10): LengthAwarePaginator
    {
        $query = $this->model->with('informations')->newQuery();
        $searchColumns = ['title'];
        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perpage);
    }

    public function update(mixed $id, array $data): mixed
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function getTrashed(int $perPage = 15)
    {
        return $this->model->onlyTrashed()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function show(mixed $id): mixed
    {
        $query = $this->model->newQuery()
            ->with('informations')
            ->where('id', $id);

        return $query->firstOrFail();
    }

    public function findBySlug(string $slug)
    {
        $query = $this->model->newQuery()
            ->with('informations')
            ->where('slug', $slug)
            ->where('published', true);

        return $query->firstOrFail();
    }

    public function findWithTrashed(string $id)
    {
        return $this->model->withTrashed()
            ->with('informations')
            ->findOrFail($id);
    }

    public function restore(string $id): void
    {
        $item = $this->model->onlyTrashed()->findOrFail($id);
        $item->restore();
    }

    public function forceDelete(string $id): void
    {
        $item = $this->model->withTrashed()->findOrFail($id);
        $item->forceDelete();
    }

    public function trashWithFilters(array $filters = [], int $perpage = 10): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->onlyTrashed();
        $query->with(['informations'  => function ($q) {
            $q->onlyTrashed();
        }]);
        $searchColumns = ['title'];
        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perpage);
    }   
}
