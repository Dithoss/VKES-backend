<?php

namespace App\Http\Controllers;

use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\CategoryHandler;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Resources\Categories\CategoryPaginateResource;
use App\Resources\Categories\CategoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryHandler $handler,
        protected CategoryRepositoryInterface $repo
    ) {}

public function index(Request $request): JsonResponse
{
    try {
        $params = $request->only([ 
            'per_page', 'page', 'search', 'sort_by', 'sort_direction',
            'letter', 'starts_with', 'name_length',
            'include_trashed', 'only_trashed',
            'date_from', 'date_to', 'date', 'month', 'year']);
        $result = $this->repo->getAll($params);

        $responseData = [
            'categories' => CategoryResource::collection($result),
            'pagination' => PaginateHelper::getPaginate($result)
        ];

        return ResponseHelper::success(
            $responseData,
            trans('alert.fetch_data_succes')
        );


    } catch (Throwable $e) {
        return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
    }
}

    public function show(mixed $id): JsonResponse
    {
        try {
            $category = $this->repo->findById($id);

            return ResponseHelper::success(
                new CategoryResource($category),
                __('alert.data_found')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->handler->create($request->validated());

            return ResponseHelper::success(
                new CategoryResource($category),
                __('alert.add_success'),
                201
            );
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.add_failed'), $e->getMessage(), 400);
        }
    }

    public function update(UpdateCategoryRequest $request, mixed $id): JsonResponse
    {
        try {
            $data = $request->validated();
            $category = $this->handler->update($id, $data);

            return ResponseHelper::success(
                new CategoryResource($category),
                __('alert.update_success')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.update_failed'), $e->getMessage(), 400);
        }
    }

    public function destroy(mixed $id): JsonResponse
    {
        try {
            $this->handler->delete($id);
            return ResponseHelper::success(null, __('alert.delete_success'));
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.delete_failed'), $e->getMessage(), 400);
        }
    }

    public function restore(mixed $id): JsonResponse
    {
        try {
            $this->handler->restore($id);
            return ResponseHelper::success(null, __('alert.user_restore_success'));
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.user_restore_failed'), $e->getMessage(), 400);
        }
    }

    public function forceDestroy(mixed $id): JsonResponse
    {
        try {
            $this->handler->forceDelete($id);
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
            $filters = $request->only(['per_page', 'page']);

            $categories = $this->repo->trash($filters);

            $responseData = [
                'categories' => CategoryResource::collection($categories),
                'pagination' => PaginateHelper::getPaginate($categories),
            ];

            return ResponseHelper::success(
                $responseData,
                __('alert.data_found')
            );
        } catch (Throwable $e) {
            return ResponseHelper::error(
                __('alert.fetch_data_failed'),
                $e->getMessage(),
                400
            );
        }
    }
}