<?php

namespace App\Http\Controllers;

use Throwable;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\ProductsHandler\ProductHandler;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Resources\Products\ProductsPaginateResource;
use App\Resources\Products\ProductsResource;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    protected $handler;
    protected $productRepo;

    public function __construct(ProductHandler $productHandler, ProductRepository $productRepository)
    {
        $this->handler = $productHandler;
        $this->productRepo = $productRepository;
    }

    public function index()
    {
        try {
            $filters = request()->only(['published', 'search', 'date_from', 'date_to', 'links', 'sort_by', 'sort_direction']);
            $perPage = request()->get('per_page', 15);
            $products = $this->productRepo->getAllProducts($filters, $perPage);

            return ResponseHelper::success(
                ProductsPaginateResource::make($products, PaginateHelper::getPaginate($products)),
                trans('alert.fetch_data_succes'),
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $product = $this->handler->handleCreateProduct($data);

            DB::commit();
            return ResponseHelper::success(
                new ProductsResource($product),
                trans('alert.add_success')
            );
        } catch (Throwable $e) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.add_failed') . " => " . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        try {
            $product = $this->productRepo->getById($id);

            return ResponseHelper::success(
                new ProductsResource($product),
                trans('alert.fetch_data_success')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function showBySlug(string $slug)
    {
        try {
            $product = $this->productRepo->getBySlug($slug);

            return ResponseHelper::success(
                new ProductsResource($product),
                trans('alert.fetch_data_success')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $updatedProduct = $this->handler->handleUpdateProduct($product->id, $data);

            DB::commit();
            return ResponseHelper::success(
                new ProductsResource($updatedProduct),
                trans('alert.update_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.update_failed') . " => " . $th->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        DB::beginTransaction();
        try {
            $this->handler->handleDeleteProduct($product->id);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.soft_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.soft_delete_failed') . " => " . $th->getMessage());
        }
    }

    public function cards(): JsonResponse
    {
        try {
            $stats = $this->handler->handleProductStats();

            return ResponseHelper::success(
                $stats,
                trans('alert.fetch_data_success')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function publish(string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $publishedProduct = $this->productRepo->publish($id);

            DB::commit();
            return ResponseHelper::success(
                new ProductsResource($publishedProduct),
                trans('alert.news_published_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.news_published_failed') . " => " . $th->getMessage());
        }
    }

    public function unpublish(string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $unpublishedProduct = $this->productRepo->unpublish($id);

            DB::commit();
            return ResponseHelper::success(
                new ProductsResource($unpublishedProduct),
                trans('alert.news_unpublished_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.news_unpublished_failed') . " => " . $th->getMessage());
        }
    }

    public function trash(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $keyword = $request->get('search');

            if ($keyword) {
                $product = $this->productRepo->searchTrashed($keyword, $perPage);
            } else {
                $product = $this->productRepo->getTrashed($perPage);
            }

            return ResponseHelper::success(
                ProductsPaginateResource::make($product, PaginateHelper::getPaginate($product)),
                trans('alert.fetch_trashed_data_success'),
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function restore(string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->productRepo->restore($id);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.news_restore_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.news_restore_failed') . " => " . $th->getMessage());
        }
    }

    public function forceDelete(string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->handler->handleForceDeleteProduct($id);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.news_permanent_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.news_permanent_delete_failed') . " => " . $th->getMessage());
        }
    }
}
