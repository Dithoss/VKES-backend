<?php

namespace App\Services;

use App\Repositories\TrainingRepository;

class TrainingService
{
    protected $trainingRepository;

    public function __construct(TrainingRepository $trainingRepository)
    {
        $this->trainingRepository = $trainingRepository;
    }

    public function getAllTrainings(int $perPage = 15)
    {
        return $this->trainingRepository->paginate($perPage);
    }

    public function findById($id)
    {
        return $this->trainingRepository->show($id);
    }

    public function createTraining(array $data)
    {
        return $this->trainingRepository->store($data);
    }

    public function updateTraining(mixed $id, array $data)
    {
        return $this->trainingRepository->update($id, $data);
    }

    public function deleteTraining(mixed $id)
    {
        return $this->trainingRepository->delete($id);
    }

    public function restoreTraining(mixed $id)
    {
        return $this->trainingRepository->restore($id);
    }

    public function getTrashedTrainings(int $perPage = 15)
    {
        return $this->trainingRepository->getTrashed($perPage);
    }

    public function searchTrashedTrainings(string $keyword, int $perPage = 15)
    {
        return $this->trainingRepository->searchTrashed($keyword, $perPage);
    }

    public function forceDeleteTraining(mixed $id)
    {
        return $this->trainingRepository->forceDelete($id);
    }

    public function searchTraining(string $keyword, int $perPage = 15)
    {
        return $this->trainingRepository->search($keyword, $perPage);
    }
}
