<?php

namespace App\Repositories;

use App\Models\Training;
use App\Repositories\BaseRepository;
use App\Interfaces\TrainingInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TrainingRepository extends BaseRepository implements TrainingInterface
{
    public function __construct(Training $model)
    {
        $this->model = $model;
    }

    public function getAll(): mixed
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function show($id): mixed
    {
        return $this->model->findOrFail($id);
    }

    public function showBySlug($slug): mixed
    {
        return $this->model->where('slug', $slug)->firstOrFail();
    }

    public function update($id, array $data): mixed
    {
        $training = $this->model->findOrFail($id);
        $training->update($data);
        return $training;
    }

    public function paginate(int $pagination = 10): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($pagination);
    }

    public function restore(mixed $id): mixed
    {
        $training = $this->model->withTrashed()->findOrFail($id);
        return $training->restore();
    }

    public function getTrashed(int $perPage = 15)
    {
        return $this->model->onlyTrashed()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function searchTrashed(?string $keyword, int $perPage = 15)
    {
        return $this->model->onlyTrashed()
            ->when(!empty($keyword), function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "{$keyword}%")
                        ->orWhere('description', 'like', "{$keyword}%");
                });
            })
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    public function forceDelete(mixed $id)
    {
        $training = $this->model->withTrashed()->findOrFail($id);
        return $training->forceDelete();
    }

    public function search(?string $keyword, int $perPage = 15, ?string $startDate = null, ?string $endDate = null, string $sortBy = 'start_date', string $direction = 'desc')
    {
        $allowedSorts = ['name', 'created_at', 'start_date'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'start_date';
        }

        $direction = strtolower($direction) === 'asc' ? 'asc' : 'desc';

        return $this->model
            ->when(!empty($keyword), function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->when(!empty($startDate) && !empty($endDate), function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate]);
            })
            ->when(!empty($startDate) && empty($endDate), function ($query) use ($startDate) {
                $query->whereDate('start_date', '=', $startDate);
            })
            ->when(empty($startDate) && !empty($endDate), function ($query) use ($endDate) {
                $query->whereDate('end_date', '=', $endDate);
            })
            ->orderBy($sortBy, $direction)
            ->paginate($perPage);
    }

    public function handleDetailStats(string $id)
    {
        $training = Training::with(['trainingRegisters' => function ($query) {
            $query->whereNull('deleted_at');
        }])->findOrFail($id);

        return $training;
    }
}
