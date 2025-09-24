<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Models\Product;
use App\Interfaces\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    public function getAll(): mixed
    {
        return $this->model->orderBy('created_at', 'desc')->get(); // ganti agar querynya tidak lama
    }

    public function getById(string $id): ?Product
    {
        return $this->model->findOrFail($id);
    }

    public function publish(mixed $id)
    {
        $product = $this->model->findOrFail($id);
        $product->update(['published' => true]);

        return $product;
    }

    public function unpublish(mixed $id)
    {
        $product = $this->model->findOrFail($id);
        $product->update(['published' => false]);

        return $product;
    }

    public function paginate(int $pagination = 10): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($pagination);
    }

    public function getAllProducts(array $filters = [], int $perPage = 15)
    {
        $query = $this->model->newQuery();
        $searchColumns = ['title', 'description'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    public function getWithFilters(array $filters = [])
    {
        $query = $this->model->newQuery();
        $searchColumns = ['title', 'description'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->get();
    }

    public function getTrashed(int $perPage = 15)
    {
        return $this->model->onlyTrashed()->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function search(?string $search, int $perPage = 15, string $sortBy = 'title', string $direction = 'desc')
    {
        $direction = strtolower($filters['direction'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        $query = $this->model
        ->when($search, function ($query) use ($search) {
            $query->where('title', 'like', "%{$search}%");
        })
        ->when($links, function ($query) use ($links) {
            $query->where('links', $links);
        })
        ->when(!is_null($published), function ($query) use ($published) {
            $query->where('published', $published);
        })
        ->when($dateFrom, function ($query) use ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        })
        ->when($dateTo, function ($query) use ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        });
        if ($sortBy === 'title') {
            $query->orderByRaw("LOWER(title) {$direction}");
        } else {
            $query->orderBy($sortBy, $direction);
        }
        return $query->paginate($perPage);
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

    public function restore(mixed $id): mixed
    {
        $news = $this->model->withTrashed()->findOrFail($id);
        return $news->restore();
    }

    public function countAll(): int
    {
        return $this->model->count();
    }

    public function getBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->firstOrFail();
    }
}
