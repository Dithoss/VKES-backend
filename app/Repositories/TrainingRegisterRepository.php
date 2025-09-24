<?php

namespace App\Repositories;

use App\Enums\TrainingRegisterStatus;
use App\Models\TrainingRegister;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Repositories\BaseRepository;
use App\Interfaces\TrainingRegisterInterface;
use App\Models\Training;
use Illuminate\Pagination\LengthAwarePaginator;

class TrainingRegisterRepository extends BaseRepository implements TrainingRegisterInterface
{
    public function __construct(TrainingRegister $model)
    {
        $this->model = $model;
    }

    public function getAll(): mixed
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function exists($userId, $trainingId): bool
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('training_id', $trainingId)
            ->exists();
    }

    public function show($id): mixed
    {
        $show = $this->model->findOrFail($id);
        return $show->load(['training', 'user']);
    }

    public function update($id, array $data): mixed
    {
        $training = $this->model->findOrFail($id);
        $training->update($data);
        return $training->load(['training', 'user']);
    }

    public function paginate(int $pagination = 10): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($pagination);
    }

    public function delete(mixed $id): bool
    {
        $training = $this->model->findOrFail($id);
        return $training->delete();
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
                        ->orWhere('institute', 'like', "{$keyword}%");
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

    public function search(?string $search, int $perPage = 15, ?string $trainingId = null, ?string $position = null, string $sortBy = 'desc', ?string $status = 'pending') {
        $sortBy = strtolower($sortBy) === 'desc' ? 'desc' : 'asc';

        return $this->model
            ->with(['training', 'user'])
            ->when(!empty($search), function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('institute', 'like', "%{$search}%");
                });
            })
            ->when(!empty($status), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when(!empty($position), function ($query) use ($position) {
                $query->where('position', $position);
            })
            ->when(!empty($trainingId), function ($query) use ($trainingId) {
                $query->where('training_id', $trainingId);
            })
            ->orderBy('created_at', $sortBy)
            ->paginate($perPage);
    }

    public function findById(string $id): ?TrainingRegister
    {
        return TrainingRegister::with('training')->find($id);
    }

    public function updateCertificateNumber(string $id, string $certificateNumber): TrainingRegister
    {
        $register = TrainingRegister::findOrFail($id);
        $register->certificate_number = $certificateNumber;
        $register->save();

        return $register;
    }

    public function getHistoryByUserId(string $userId): Collection
    {
        return TrainingRegister::with(['training', 'user'])
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function markAttendance($userId, $trainingRegisterId): ?TrainingRegister
    {
        $register = TrainingRegister::where('user_id', $userId)
            ->where('id', $trainingRegisterId)
            ->first();

        if (!$register) {
            return null;
        }

        $register->is_present = true;
        $register->attendance_time = now();
        $register->save();

        return $register->load(['training', 'user']);
    }

    public function userTrainingStats()
    {
        return Training::withCount(['trainingRegisters' => function($query) {
            $query->whereNull('deleted_at');
        }])
        ->whereNull('deleted_at')
        ->orderBy('training_registers_count', 'desc')
        ->get();
    }

    public function findWithTraining(string $id)
    {
        return $this->model->with('training')->where('id', $id)->firstOrFail();
    }

    public function active(string $id): mixed
    {
        $register = $this->model->findOrFail($id);

        $register->update([
            'status' => TrainingRegisterStatus::PAID->value,
        ]);

        return $register->load(['training', 'user']);
    }
}
