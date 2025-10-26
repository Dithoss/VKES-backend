<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Handler\TrainingHandler;
use App\Repositories\TrainingRepository;
use App\Resources\Training\TrainingResource;
use App\Http\Requests\Training\StoreTrainingRequest;
use App\Resources\Training\TrainingPaginateResource;
use App\Http\Requests\Training\UpdateTrainingRequest;
use App\Resources\Training\TrainingDetailStatsResource;

class TrainingController extends Controller
{
    protected $trainingRepository;
    protected $trainingHandler;

    public function __construct(TrainingRepository $trainingRepository, TrainingHandler $trainingHandler)
    {
        $this->trainingRepository = $trainingRepository;
        $this->trainingHandler = $trainingHandler;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $keyword = $request->get('keyword');
            $perPage = $request->get('per_page', 10);
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $sortBy     = $request->get('sort_by', 'start_date');
            $direction  = $request->get('direction', 'desc');

            $trainings = $this->trainingRepository->search($keyword, $perPage, $startDate, $endDate, $sortBy, $direction);

            return ResponseHelper::success(
                TrainingPaginateResource::withPagination($trainings, PaginateHelper::getPaginate($trainings)),
                "Data pelatihan",
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $training = $this->trainingRepository->show($id);

            return ResponseHelper::success(
                new TrainingResource($training),
                "Detail pelatihan"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mendapatkan detail pelatihan");
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $training = $this->trainingRepository->showBySlug($slug);

            return ResponseHelper::success(
                new TrainingResource($training),
                "Detail pelatihan"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mendapatkan detail pelatihan");
        }
    }

    public function store(StoreTrainingRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $data = $this->trainingHandler->handleUpload($data, $request);

            $training = $this->trainingRepository->store($data);

            return ResponseHelper::success(
                new TrainingResource($training),
                "Data pelatihan berhasil ditambahkan"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal menambahkan data pelatihan");
        }
    }

    public function update(UpdateTrainingRequest $request, string $id): JsonResponse
    {
        $data = $request->validated();

        try {
            $training = $this->trainingRepository->show($id);

            $data['certificate_template'] = $training->certificate_template;
            $data['photo'] = $training->photo;

            $data = $this->trainingHandler->handleUpload($data, $request);

            $updatedTraining = $this->trainingRepository->update($id, $data);

            return ResponseHelper::success(
                new TrainingResource($updatedTraining),
                "Data pelatihan berhasil diperbarui"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal memperbarui data pelatihan");
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->trainingRepository->delete($id);
            return ResponseHelper::success(message: "Data pelatihan berhasil dihapus (soft delete)");
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal menghapus data pelatihan");
        }
    }

    public function upcoming(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $upcomingTrainings = $this->trainingHandler->getUpcomingTrainings($perPage);

            return ResponseHelper::success(
                TrainingPaginateResource::make($upcomingTrainings, PaginateHelper::getPaginate($upcomingTrainings)),
                pagination: true,
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function details(string $id)
    {
        try {
            $details = $this->trainingRepository->handleDetailStats($id);

            return ResponseHelper::success(
                new TrainingDetailStatsResource($details),
                "Detail training berhasil diambil"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function trash(Request $request): JsonResponse
    {
        try {
            $keyword = $request->get('keyword');
            $perPage = $request->get('per_page', 10);

            $trainings = $this->trainingRepository->searchTrashed($keyword, $perPage);

            return ResponseHelper::success(
                TrainingPaginateResource::withPagination($trainings, PaginateHelper::getPaginate($trainings)),
                "Berhasil mendapatkan data pelatihan yang terhapus",
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mendapatkan data pelatihan yang terhapus");
        }
    }

    public function restore(string $id): JsonResponse
    {
        try {
            $this->trainingRepository->restore($id);
            return ResponseHelper::success(message: "Data pelatihan berhasil dikembalikan");
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mengembalikan data pelatihan");
        }
    }

    public function forceDelete(string $id): JsonResponse
    {
        try {
            $this->trainingRepository->forceDelete($id);
            return ResponseHelper::success(message: "Data pelatihan berhasil dihapus permanen");
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal menghapus permanen data pelatihan");
        }
    }
}
