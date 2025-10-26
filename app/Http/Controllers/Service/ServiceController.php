<?php

namespace App\Http\Controllers\Service;

use Throwable;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Handler\ServiceHandler;
use App\Resources\Service\ServiceResource;
use App\Interfaces\Service\ServiceInterface;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Resources\Service\ServicePaginateResource;
use App\Http\Requests\Service\UpdateServiceRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ServiceController extends Controller
{
    protected ServiceHandler $serviceHandler;
    protected ServiceInterface $serviceRepository;

    public function __construct(ServiceHandler $serviceHandler, ServiceInterface $serviceRepository)
    {
        $this->serviceHandler = $serviceHandler;
        $this->serviceRepository = $serviceRepository;
    }

    /**
     * List services with filters.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'search',
            'sort_by',
            'sort_direction',
            'published',
            'date_from',
            'date_to',
            'published_at',
            'per_page',
            'date',
        ]);
        try {
            $paginated = $this->serviceRepository->getWithFilters($filters);

            return ResponseHelper::success(new ServicePaginateResource($paginated, PaginateHelper::getPaginate($paginated)), trans('alert.fetch_data_success'), pagination: true);
        } catch (Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Store service.
     */
    public function store(StoreServiceRequest $request)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {

            $model = $this->serviceHandler->store($payload);
            DB::commit();

            return ResponseHelper::success(ServiceResource::make($model->load('informations')),  trans('alert.add_success'), 201);
        } catch (Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.add_failed') . ' - ' . $th->getMessage());
        }
    }

    public function show(string $id)
    {
        try {
            $model = $this->serviceRepository->show($id);
            return ResponseHelper::success(ServiceResource::make($model->load('informations')), trans('alert.fetch_data_success'));
        } catch (ModelNotFoundException $th) {
            return ResponseHelper::error(message: trans('alert.data_not_found'));
        } catch (Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Show detail by slug.
     */
    public function showBySlug(String $slug)
    {
        try {
            $model = $this->serviceRepository->findBySlug($slug);
            return ResponseHelper::success(ServiceResource::make($model->load('informations')), trans('alert.fetch_data_success'));
        } catch (ModelNotFoundException $th) {
            return ResponseHelper::error(message: trans('alert.data_not_found'));
        } catch (Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Update service.
     */
    public function update(UpdateServiceRequest $request, string $id)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {

            $model = $this->serviceHandler->update($id, $payload);
            DB::commit();

            return ResponseHelper::success(ServiceResource::make($model->load('informations')), trans('alert.update_success'));
        } catch (ModelNotFoundException $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.data_not_found'));
        } catch (Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.update_failed') . ' - ' . $th->getMessage());
        }
    }

    /**
     * Soft delete
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $this->serviceRepository->delete($id);
            DB::commit();
            return ResponseHelper::success(null, trans('alert.delete_success'));
        } catch (ModelNotFoundException $th) {
            DB::rollback();
            return ResponseHelper::error(message: trans('alert.data_not_found'));
        } catch (Throwable $th) {
            // If constraint error, you might detect SQLSTATE etc and map to delete_constrained
            DB::rollback();
            return ResponseHelper::error(message: trans('alert.delete_failed') . ' - ' . $th->getMessage());
        }
    }

    /**
     * Restore soft deleted
     */
    public function restore(string $id)
    {
        DB::beginTransaction();
        try {
            $this->serviceRepository->restore($id);
            DB::commit();
            return ResponseHelper::success(null, trans('alert.data_change_success'));
        } catch (ModelNotFoundException $th) {
            DB::rollback();
            return ResponseHelper::error(message: trans('alert.data_not_found'));
        } catch (Throwable $th) {
            DB::rollback();
            return ResponseHelper::error(message: trans('alert.user_restore_failed') . ' - ' . $th->getMessage());
        }
    }

    /**
     * Force delete permanently
     */
    public function forceDelete(string $id)
    {
        DB::beginTransaction();
        try {
            $this->serviceHandler->forceDelete($id);
            DB::commit();
            return ResponseHelper::success(null, trans('alert.delete_success'));
        } catch (ModelNotFoundException $th) {
            DB::rollback();
            return ResponseHelper::error(message: trans('alert.data_not_found'));
        } catch (Throwable $th) {
            DB::rollback();
            return ResponseHelper::error(message: trans('alert.delete_failed') . ' - ' . $th->getMessage());
        }
    }

    /**
     * Show trashed list
     */
    public function trash(Request $request)
    {
        $filters = $request->only([
            'search',
            'sort_by',
            'sort_direction',
            'published',
            'date_from',
            'date_to',
            'published_at',
            'per_page',
            'date',
        ]);
        try {
            $paginated = $this->serviceRepository->trashWithFilters($filters);
            return ResponseHelper::success(new ServicePaginateResource($paginated, PaginateHelper::getPaginate($paginated)), trans('alert.fetch_data_success'), pagination: true);
        } catch (Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function cards()
    {
        try {
            $stats = $this->serviceHandler->handleServiceStats();

            return ResponseHelper::success(
                $stats,
                trans('alert.fetch_data_success'),
            );
        } catch (Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }
}
