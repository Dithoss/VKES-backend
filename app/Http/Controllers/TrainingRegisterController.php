<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\TrainingRegisterHandler;
use App\Services\TrainingRegisterService;
use App\Repositories\TrainingRegisterRepository;
use App\Resources\TrainingRegister\TrainingRegisterResource;
use App\Resources\TrainingRegister\TrainingRegisterCollection;
use App\Http\Requests\TrainingRegister\StoreTrainingRegisterRequest;
use App\Http\Requests\TrainingRegister\UpdateTrainingRegisterRequest;
use GuzzleHttp\Psr7\Response;

class TrainingRegisterController extends Controller
{
    protected $repository;
    protected $handler;

    public function __construct(TrainingRegisterRepository $repository, TrainingRegisterHandler $handler)
    {
        $this->repository = $repository;
        $this->handler = $handler;
    }

    public function index(Request $request)
    {
        try {
            $search    = $request->get('search');
            $position  = $request->get('position');
            $trainingId = $request->get('training_id');
            $perPage   = $request->get('per_page', 10);
            $sortBy    = $request->get('sort_by', 'desc');
            $status    = $request->get('status', 'pending');

            $register = $this->repository->search(
                $search,
                $perPage,
                $trainingId,
                $position,
                $sortBy,
                $status
            );

            return ResponseHelper::success(
                new TrainingRegisterCollection($register, PaginateHelper::getPaginate($register)),
                message: "Berhasil mengambil data registrasi pelatihan"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mengambil data registrasi pelatihan" . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $register = $this->repository->show($id);
            return ResponseHelper::success(
                new TrainingRegisterResource($register),
                message: "Berhasil mengambil data registrasi pelatihan"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mengambil data registrasi pelatihan");
        }
    }

    public function store(StoreTrainingRegisterRequest $request)
    {
        $data = $request->validated();

        try {
            $register = $this->handler->register($data);
            return ResponseHelper::success(
                new TrainingRegisterResource($register),
                message: "Berhasil melakukan registrasi pelatihan"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal melakukan registrasi pelatihan");
        }
    }

    public function update(UpdateTrainingRegisterRequest $request, string $id)
    {
        $data = $request->validated();

        try {
            $updatedRegister = $this->repository->update($id, $data);
            return ResponseHelper::success(
                new TrainingRegisterResource($updatedRegister),
                "Data pendaftaran berhasil diperbarui"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal memperbarui data pendaftaran");
        }
    }

    public function destroy(string $id)
    {
        try {
            $this->repository->delete($id);
            return ResponseHelper::success(message: "Data pendaftaran berhasil dihapus (soft delete)");
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal menghapus data pendaftaran");
        }
    }

    public function cards()
    {
        try {
            $stats = $this->handler->handleUserTrainingStats();

            return ResponseHelper::success(
                $stats,
                trans('alert.data_found')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function trash(Request $request)
    {
        try {
            $keyword = $request->get('keyword');
            $perPage = $request->get('per_page', 10);

            $trashed = $this->repository->searchTrashed($keyword, $perPage);

            return ResponseHelper::success(
                new TrainingRegisterCollection($trashed, PaginateHelper::getPaginate($trashed)),
                "Berhasil mendapatkan data pendaftaran yang terhapus",
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mendapatkan data pendaftaran yang terhapus" . $th->getMessage());
        }
    }

    public function restore(string $id)
    {
        try {
            $this->repository->restore($id);
            return ResponseHelper::success(message: "Data pendaftaran berhasil dikembalikan");
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mengembalikan data pendaftaran" . $th->getMessage());
        }
    }

    public function forceDelete(string $id)
    {
        try {
            $this->repository->forceDelete($id);
            return ResponseHelper::success(message: "Data pendaftaran berhasil dihapus permanen");
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal menghapus permanen data pendaftaran");
        }
    }

    public function history(Request $request)
    {
        try {
            $userId = $request->user()->id;

            $history = $this->repository->getHistoryByUserId($userId);

            return ResponseHelper::success(
                data: TrainingRegisterResource::collection($history),
                message: "Berhasil mengambil riwayat pendaftaran"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mengambil riwayat pendaftaran");
        }
    }

    public function attendance(Request $request, $trainingRegisterId)
    {
        try {
            $userId = $request->user()->id;

            $register = $this->repository->markAttendance($userId, $trainingRegisterId);

            if ($register) {
                return ResponseHelper::success(
                    new TrainingRegisterResource($register),
                    message: "Absensi berhasil"
                );
            }

            return ResponseHelper::error(message: "Data tidak ditemukan");
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal melakukan absensi");
        }
    }
}