<?php

namespace App\Repositories\Service;

use Carbon\Carbon;
use App\Models\Service;
use App\Traits\Filterable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use App\Interfaces\Service\ServiceInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * ServiceRepository
 *
 * Extends BaseRepository so common methods are inherited.
 * Implements ServiceInterface for service-specific methods.
 */
class ServiceRepository extends BaseRepository implements ServiceInterface
{
    use Filterable;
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

    public function getWithFilters(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->newQuery();
        $query = $this->applyFilters($query, $filters);
        $query->with('informations');

        $perPage = (int) Arr::get($filters, 'per_page', 15);
        return $query->paginate($perPage);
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

    public function trashWithFilters(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->onlyTrashed();
        $query = $this->applyFilters($query, $filters);
        $query->with(['informations'  => function ($q) {
            $q->onlyTrashed();
        }]);

        $perPage = (int) Arr::get($filters, 'per_page', 15);
        return $query->paginate($perPage);
    }
}
