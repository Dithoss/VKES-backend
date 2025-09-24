<?php

namespace App\Http\Handler;

use Illuminate\Support\Facades\DB;
use App\Repositories\TrainingRegisterRepository;
use App\Resources\TrainingRegister\TrainingStatResource;

class TrainingRegisterHandler
{
    protected $TrainingRegisterRepository;

    public function __construct(TrainingRegisterRepository $TrainingRegisterRepository)
    {
        $this->TrainingRegisterRepository = $TrainingRegisterRepository;
    }

    public function register(array $data)
    {
        $data['user_id'] = $data['user_id'] ?? auth()->id();

        $data['status'] = 'pending';
        if ($this->TrainingRegisterRepository->exists($data['user_id'], $data['training_id'])) {
            throw new \Exception("User sudah terdaftar di training ini");
        }

        $register = $this->TrainingRegisterRepository->store($data);

        return $register->load(['training', 'user']);
    }

    public function handleUserTrainingStats()
    {
        $totalUser = $this->TrainingRegisterRepository->getAll();
        $trashedUser = $this->TrainingRegisterRepository->getTrashed(999);
        $trainingStats = $this->TrainingRegisterRepository->userTrainingStats();

        return [
            'total_user' => $totalUser->count(),
            'trashed' => $trashedUser->total(),
            'training_statistic' => TrainingStatResource::collection($trainingStats),
        ];
    }
}
