<?php

namespace App\Repositories\News;

use App\Helpers\QueryFilterHelper;
use App\Models\News;
use App\Repositories\BaseRepository;
use App\Interfaces\News\NewsInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsRepository extends BaseRepository implements NewsInterface
{
    public function __construct(News $model)
    {
        $this->model = $model;
    }

    public function getAll(): mixed
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function getById(string $id): ?News
    {
        return $this->model->with('category')->findOrFail($id);
    }

    public function paginate(int $pagination = 10): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($pagination);
    }

    public function restore(mixed $id): mixed
    {
        $news = $this->model->withTrashed()->findOrFail($id);
        return $news->restore();
    }

    public function getWithFilters(array $filters = [])
    {
        $query = $this->model->newQuery();
        $searchColumns = ['title', 'description'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->get();
    }

    public function getAllNews(array $filters = [], int $perPage = 15)
    {
        $query = $this->model->with('category')->newQuery();
        $searchColumns = ['title', 'description'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        if (isset($filters['category_id']) && !empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    public function getPublishedNews(int $perPage = 15)
    {
        return $this->model->with('category')->published()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getDraftNews(int $perPage = 15)
    {
        return $this->model->with('category')->draft()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getTrashed(int $perPage = 15)
    {
        return $this->model->with('category')->onlyTrashed()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function searchTrashed(string $keyword, int $perPage = 15)
    {
        return $this->model->onlyTrashed()
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    public function forceDelete(mixed $id)
    {
        $news = $this->model->withTrashed()->findOrFail($id);
        return $news->forceDelete();
    }

    public function publish(mixed $id)
    {
        $news = $this->model->findOrFail($id);
        $news->update(['published' => true]);

        return $news;
    }

    public function unpublish(mixed $id)
    {
        $news = $this->model->findOrFail($id);
        $news->update(['published' => false]);

        return $news;
    }

    public function search(string $keyword, int $perPage = 15)
    {
        return $this->model
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function showBySlug(string $slug)
    {
        return $this->model->with('category')->where('slug', $slug)->firstOrFail();
    }
}
