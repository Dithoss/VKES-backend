<?php

namespace App\Repositories;

use App\Models\Team;
use App\Interfaces\TeamInterface;
use App\Helpers\QueryFilterHelper;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamRepository extends BaseRepository implements TeamInterface
{
    public function __construct(Team $model)
    {
        $this->model = $model;
    }

    public function getAll(): mixed
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function getById(string $id): ?Team
    {
        return $this->model->findOrFail($id);
    }

    public function countAll(): int
    {
        return $this->model->count();
    }

    public function show($id): mixed
    {
        return $this->model->findOrFail($id);
    }

    public function update($id, array $data): mixed
    {
        $team = $this->model->findOrFail($id);
        $team->update($data);
        return $team;
    }

    public function paginate(int $pagination = 10): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($pagination);
    }

    public function getAllTeam(array $filters = [], int $perPage = 15)
    {
        $query = $this->model->newQuery();
        $searchColumns = ['name', 'position'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    public function restore(mixed $id): mixed
    {
        $team = $this->model->withTrashed()->findOrFail($id);
        return $team->restore();
    }

    public function getTrashed(int $perPage = 15)
    {
        return $this->model->onlyTrashed()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function searchTrashed(string $keyword, int $perPage = 15)
    {
        return $this->model->onlyTrashed()
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('position', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    public function forceDelete(mixed $id)
    {
        $team = $this->model->withTrashed()->findOrFail($id);
        return $team->forceDelete();
    }

    public function search(?string $keyword, int $perPage = 15, ?string $sortBy = 'desc')
    {
        $sortBy = strtolower($sortBy) === 'desc' ? 'desc' : 'asc';
        return $this->model
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('position', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('name', $sortBy)
            ->paginate($perPage);
    }

    public function getBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->firstOrFail();
    }
}
