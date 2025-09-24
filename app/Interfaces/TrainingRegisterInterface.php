<?php
        
namespace App\Interfaces;
        
use App\Interfaces\Eloquent\GetAllnterface;
use App\Interfaces\Eloquent\RestoreInterface;
use App\Interfaces\Eloquent\PaginateInterface;
use App\Models\TrainingRegister;
use Illuminate\Support\Collection;

interface TrainingRegisterInterface extends BaseInterface, GetAllnterface, PaginateInterface, RestoreInterface
{
    public function search(string $keyword, int $perPage = 15);
    public function getTrashed(int $perPage = 15);
    public function searchTrashed(string $keyword, int $perPage = 15);
    public function forceDelete(mixed $id);

    public function findById(string $id): ?TrainingRegister;

    public function updateCertificateNumber(string $id, string $certificateNumber): TrainingRegister;

    public function getHistoryByUserId(string $userId): Collection;

    public function markAttendance($userId, $trainingRegisterId): ?TrainingRegister;
}