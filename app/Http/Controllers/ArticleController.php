<?php

namespace App\Http\Controllers;

use App\Helpers\PaginateHelper;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Handler\ArticleHandler;
use App\Repositories\ArticleRepository;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Resources\Articles\ArticleResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Resources\Articles\ArticlePaginateResource;
class ArticleController extends Controller
{
    public function __construct(
        protected ArticleHandler $handler,
        protected ArticleRepository $repo
    ) {}
    public function index(Request $request): JsonResponse
    {
        try {
        $params = $request->only([
            'per_page', 'page', 'search', 'category_id', 'published', 'sort_by', 'sort_dir',
            'author_id', 'created_from', 'created_to', 'published_from', 'published_to',
            'date_from','date','date_to','published_date', 'month', 'year' 
        ]);

            $result = $this->repo->getAllArticles($params);

            $paginate = PaginateHelper::getPaginate($result);

            $resourceCollection = new ArticlePaginateResource(
                $result, 
                $paginate
            );

            return ResponseHelper::success($resourceCollection,__('alert.data_found'),
                Response::HTTP_OK, true 
            );
        } catch (\Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'),$e->getMessage(),400);
        }
    }


    /**
     * Get only published articles (for public API)
     */
    public function published(Request $request): JsonResponse
    {
        try {
            $params = $request->only([
                'per_page', 'page', 'search', 'category_id', 'sort_by', 'sort_dir',
                'author_id', 'created_from', 'created_to', 'published_from', 'published_to'
            ]);

            $result = $this->handler->getPublished($params);
            $resourceCollection = ArticleResource::collection($result);

            return ResponseHelper::success($resourceCollection, __('alert.data_found'));
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }

    /**
     * Get only draft articles (for admin)
     */
    public function drafts(Request $request): JsonResponse
    {
        try {
            $params = $request->only([
                'per_page', 'page', 'search', 'category_id', 'sort_by', 'sort_dir',
                'author_id', 'created_from', 'created_to'
            ]);

            $result = $this->handler->getDrafts($params);
            $resourceCollection = ArticleResource::collection($result);

            return ResponseHelper::success($resourceCollection, __('alert.data_found'));
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $article = $this->repo->getById($id);
            return ResponseHelper::success(
                new ArticleResource($article),
                __('alert.data_found')
            );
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
                new ArticleResource($article),
                __('alert.data_found')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }

    /**
     * Get published article by slug (for public view)
     */
    public function showPublishedBySlug(string $slug): JsonResponse
    {
        try {
            $article = $this->handler->getPublishedBySlug($slug);

            return ResponseHelper::success(
                new ArticleResource($article),
                __('alert.data_found')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }

    public function store(StoreArticleRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image_file'] = $request->file('image');
                unset($data['image']);
            }

            $article = $this->handler->create($data);

            return ResponseHelper::success(
                new ArticleResource($article),
                __('alert.add_success'),
                201
            );
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.add_failed'), $e->getMessage(), 400);
        }
    }

    public function update(UpdateArticleRequest $request, string $id): JsonResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image_file'] = $request->file('image');
                unset($data['image']);
            }

            $article = $this->handler->update($id, $data);

            return ResponseHelper::success(
                new ArticleResource($article),
                __('alert.update_success')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.update_failed'), $e->getMessage(), 400);
        }
    }

    /**
     * Publish an article
     */
    public function publish(string $id): JsonResponse
    {
        try {
            $article = $this->handler->publish($id);

            return ResponseHelper::success(
                new ArticleResource($article),
                __('Article published successfully')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('Failed to publish article'), $e->getMessage(), 400);
        }
    }

    /**
     * Unpublish an article (make it draft)
     */
    public function unpublish(string $id): JsonResponse
    {
        try {
            $article = $this->handler->unpublish($id);

            return ResponseHelper::success(
                new ArticleResource($article),
                __('Article unpublished successfully')
            );
        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error(__('alert.data_not_found'), 404);
        } catch (Throwable $e) {
            return ResponseHelper::error(__('Failed to unpublish article'), $e->getMessage(), 400);
        }
    }

    public function destroy(string $id): JsonResponse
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

    public function restore(string $id): JsonResponse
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

    public function forceDelete(string $id): JsonResponse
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
            $filters = $request->only([
                'search',
                'sort',
                'published',
                'created_from',
                'published_from',
                'per_page',
                'category_id',
                'author_id'
            ]);

            $articles = $this->handler->trash($filters);
            $resourceCollection = ArticleResource::collection($articles);

            return ResponseHelper::success($resourceCollection, __('alert.data_found'));
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }
}