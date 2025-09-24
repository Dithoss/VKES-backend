<?php

namespace App\Http\Controllers;

use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\HealthScreeningHandler;
use App\Http\Requests\StoreHealthScreeningRequest;
use App\Http\Requests\UpdateHealthScreeningRequest;
use App\Resources\Health\HealthScreeningPaginateResource;
use App\Resources\Health\UserHealthScreeningPaginateResource;
use App\Repositories\Interfaces\HealthScreeningRepositoryInterface;
use App\Repositories\Interfaces\QuestionnaireRepositoryInterface;
use App\Resources\Health\CreateHealthScreeningResource;
use App\Resources\Health\HealthScreeningListResource;
use App\Resources\Health\HealthScreeningResource;
use App\Resources\Health\UserHealthScreeningResource;
use App\Resources\Questionnaires\QuestionnaireResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class HealthScreeningController extends Controller
{
    public function __construct(
        protected HealthScreeningHandler $handler,
        protected HealthScreeningRepositoryInterface $repo,
        protected QuestionnaireRepositoryInterface $questionnaireRepo
    ) {}
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['per_page', 'page', 'search', 'sort_by', 'sort_dir', 'created_from', 'created_to']);
            $perPage = (int) $request->get('per_page', 10);

            $screenings = $this->repo->paginate($filters, $perPage);

            return ResponseHelper::success(
                HealthScreeningPaginateResource::withPagination($screenings, PaginateHelper::getPaginate($screenings)),
                trans('alert.data_found')
            );

        } catch (Throwable $e) {
            return ResponseHelper::error(
                trans('alert.fetch_data_failed'), 
                $e->getMessage()
            );
        }
    }

    public function userIndex(Request $request): JsonResponse 
    {
        try {
            $filters = $request->only(['per_page', 'page', 'search', 'sort_by', 'sort_dir', 'created_from', 'created_to']);
            $perPage = (int) $request->get('per_page', 10);

            $screenings = $this->repo->paginate($filters, $perPage);
            
            return ResponseHelper::success(
                UserHealthScreeningPaginateResource::withPagination($screenings, PaginateHelper::getPaginate($screenings)),
                trans('alert.data_found')
            );

        } catch (Throwable $e) {
            return ResponseHelper::error(
                trans('alert.fetch_data_failed'), 
                $e->getMessage()
            );
        }
    }

    public function store(StoreHealthScreeningRequest $request): JsonResponse
    {
        try {
            $screening = $this->handler->create($request->validated());

            return ResponseHelper::success(
                new CreateHealthScreeningResource($screening),
                __('alert.add_success'),
                201
            );
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.add_failed'), $e->getMessage(), 400);
        }
    }
    public function questionnaireIndex(Request $request, string $screeningId): JsonResponse
    {
        try {
            $params  = $request->only(['per_page', 'page', 'search', 'sort_by', 'sort_dir']);
            $perPage = $params['per_page'] ?? 10;

            $query = $this->questionnaireRepo
                ->getBaseQueryByScreeningId($screeningId)
                ->with('options')
                ->orderBy('order_number');

            if (!empty($params['search'])) {
                $query->where('question', 'like', "%{$params['search']}%");
            }

            $questionnaires = $query->paginate($perPage);

            $responseData = [
                'data' => QuestionnaireResource::collection($questionnaires),
                'meta' => PaginateHelper::getPaginate($questionnaires),
            ];

            return ResponseHelper::success($responseData, __('alert.data_found'));

        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }
    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $article = $this->repo->findBySlug($slug);

            return ResponseHelper::success(
                new HealthScreeningListResource($article),
                __('alert.data_found')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }
    public function show(string $id): JsonResponse
    {
        try {
            $screening = $this->repo->findByIdWithRelations($id);

            return ResponseHelper::success(
                new HealthScreeningListResource($screening),
                __('alert.data_found')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }

    public function update(string $id, UpdateHealthScreeningRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $screening = $this->handler->update($id, $validated);

            return ResponseHelper::success(
                new CreateHealthScreeningResource($screening),
                __('alert.update_success')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.update_failed'), $e->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->repo->delete($id);

            return ResponseHelper::success(null, __('alert.delete_success'));
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.delete_failed'), $e->getMessage(), 400);
        }
    }

    public function restore(string $id): JsonResponse
    {
        try {
            $this->repo->restore($id);
            return ResponseHelper::success(null, __('alert.user_restore_success'));
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.user_restore_failed'), $e->getMessage(), 400);
        }
    }

    public function forceDelete(string $id): JsonResponse
    {
        try {
            $this->repo->forceDelete($id);
            return ResponseHelper::success(null, __('alert.delete_success'));
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.delete_failed'), $e->getMessage(), 400);
        }
    }

    public function trash(Request $request): JsonResponse
    {
        try {
            $filters = $request->only([
                'search',
                'sort',
                'published',
                'created_from',
                'published_from',
                'per_page',
            ]);
            $screenings = $this->repo->trash($filters);
            $resourceCollection = HealthScreeningListResource::collection($screenings);

            return ResponseHelper::success($resourceCollection, __('alert.data_found'));
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }
}
