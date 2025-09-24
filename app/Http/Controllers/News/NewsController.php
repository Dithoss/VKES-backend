<?php

namespace App\Http\Controllers\News;

use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Handler\NewsHandler\NewsHandler;
use App\Resources\News\NewsResource;
use App\Http\Requests\News\StoreNewsRequest;
use App\Resources\News\NewsPaginateResource;
use App\Models\News;
use App\Repositories\News\NewsRepository;

class NewsController extends Controller
{
    protected $handler;
    protected $newsRepo;

    public function __construct(NewsHandler $newsHandler, NewsRepository $newsRepository)
    {
        $this->handler = $newsHandler;
        $this->newsRepo = $newsRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only([
                'published',
                'sort_by',
                'sort_direction',
                'search',
                'category_id',
                'date_from',
                'date_to'
            ]);
            $perPage = $request->get('per_page', 10);

            $news = $this->newsRepo->getAllNews($filters, $perPage);

            return ResponseHelper::success(
                NewsPaginateResource::make($news, PaginateHelper::getPaginate($news)),
                trans('alert.fetch_data_succes'),
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNewsRequest $request): JsonResponse
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $news = $this->handler->handleCreateNews($data);

            DB::commit();
            return ResponseHelper::success(
                new NewsResource($news),
                trans('alert.add_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.add_failed') . " => " . $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $news = $this->newsRepo->getById($id);

            return ResponseHelper::success(
                new NewsResource($news),
                trans('alert.fetch_data_success')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $news = $this->newsRepo->showBySlug($slug);

            return ResponseHelper::success(
                new NewsResource($news),
                trans('alert.fetch_data_success')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreNewsRequest $request, News $news): JsonResponse
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $updatedNews = $this->handler->handleUpdateNews($news->id, $data);

            DB::commit();
            return ResponseHelper::success(
                new NewsResource($updatedNews),
                trans('alert.update_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.update_failed') . " => " . $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->handler->handleDeleteNews($news->id);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.news_soft_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.news_soft_delete_failed') . " => " . $th->getMessage());
        }
    }

    public function stats(): JsonResponse
    {
        try {
            $stats = $this->handler->handleNewsStats();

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
            $publishedNews = $this->newsRepo->publish($id);

            DB::commit();
            return ResponseHelper::success(
                new NewsResource($publishedNews),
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
            $unpublishedNews = $this->newsRepo->unpublish($id);

            DB::commit();
            return ResponseHelper::success(
                new NewsResource($unpublishedNews),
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
            $perPage = $request->get('per_page', 10);
            $keyword = $request->get('search');

            if ($keyword) {
                $news = $this->newsRepo->searchTrashed($keyword, $perPage);
            } else {
                $news = $this->newsRepo->getTrashed($perPage);
            }

            return ResponseHelper::success(
                NewsPaginateResource::make($news, PaginateHelper::getPaginate($news)),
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
            $this->newsRepo->restore($id);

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
            $this->handler->handleForceDeleteNews($id);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.news_permanent_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.news_permanent_delete_failed') . " => " . $th->getMessage());
        }
    }
}
