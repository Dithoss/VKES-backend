<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Helpers\UploadHelper;
use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Traits\Filterable;

class ArticleRepository
{
    protected Article $model;

    public function __construct(Article $model)
    {
        $this->model = $model;
    }

    /**
     *
     * @param  array<string,mixed>  $params
     * @return Builder
     */
    protected function baseQuery(array $params = []): Builder
    {
        $query = $this->model->newQuery()->with(['category', 'author']);
        $searchColumns = ['title', 'description'];

        QueryFilterHelper::applyFilters($query, $params, $searchColumns);

        if (!empty($params['author_id'])) {
            $query->where('user_id', $params['author_id']);
        }

        if (!empty($params['created_from']) && !empty($params['created_to'])) {
            $query->whereBetween('created_at', [$params['created_from'], $params['created_to']]);
        }

        if (!empty($params['published_from']) && !empty($params['published_to'])) {
            $query->whereBetween('published_at', [$params['published_from'], $params['published_to']]);
        }

        if (!empty($params['published_date'])) {
            $query->whereDate('published_at', $params['published_date']);
        }

        return $query;
    }


    public function getPublished(array $filters = []): LengthAwarePaginator
    {
        $filters['published'] = true;
        
        $query = $this->baseQuery($filters);
        QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');
        $query->whereNotNull('published_at');

        $perPage = $filters['per_page'] ?? 10;
        return $query->paginate($perPage);
    }

    public function getDrafts(array $filters = []): LengthAwarePaginator
    {
        $filters['published'] = false;
        
        $query = $this->baseQuery($filters);
        
        QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');

        $perPage = $filters['per_page'] ?? 10;
        return $query->paginate($perPage);
    }

    public function paginate(array $filters = [])
    {
        $query = $this->baseQuery($filters);
        QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');
        QueryFilterHelper::applySorting($query, [], 'created_at', isset($filters['sort_dir']) ? $filters['sort_dir'] : 'desc');

        $perPage = $filters['per_page'] ?? 10;
        return $query->paginate($perPage);
    }
    public function getAllArticles(array $filters = [], int $perPage = 10)
    {
        $query = $this->model->with(['category', 'author'])->newQuery();
        $searchColumns = ['title', 'description'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        
        if (isset($filters['category_id']) && !empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['author_id']) && !empty($filters['author_id'])) {
            $query->where('user_id', $filters['author_id']);
        }

        QueryFilterHelper::applySorting($query, $filters, 'created_at', 'desc');

        return $query->paginate($perPage);
    }



    public function findPublishedBySlug(string $slug): Article
    {
        $query = $this->model->newQuery()->with(['category', 'author']);
        $model = $query->where('slug', $slug)
                      ->where('published', true)
                      ->whereNotNull('published_at')
                      ->first();
        
        if (!$model) {
            throw new ModelNotFoundException('Published article not found');
        }

        return $model;
    }


    public function findById(string $id): Article
    {
        $model = $this->model->withTrashed()->find($id);
        if (!$model) {
            throw new ModelNotFoundException('Article not found');
        }
        return $model;
    }

    public function getById(string $id): Article
    {
        return $this->model->with('category')->findOrFail($id);
    }

    public function findBySlug(string|int $slug): Article
    {
        $query = $this->model->newQuery()->with('category');
        $model = $query->where('slug', $slug)->first();
        if (!$model) {
            throw new ModelNotFoundException('Article not found');
        }

        return $model;
    }

    /**
     * Create article (ensures id uuid if not provided).
     *
     * @param  array<string,mixed>  $data
     * @return Article
     */
    public function store(array $data): Article
    {
        $data['id'] = $data['id'] ?? (string) Str::uuid();

        if (!array_key_exists('description', $data)) {
            $data['description'] = null;
        }

        return $this->model->create($data);
    }

    /**
     * Update article.
     *
     * @param  string|int  $id
     * @param  array<string,mixed>  $data
     * @return Article
     */
    public function update(string|int $id, array $data): Article
    {
        $model = $this->findById($id);
        $model->update($data);

        return $model->fresh();
    }

    /**
     * Soft delete article.
     *
     * @param  string|int  $id
     * @return bool
     */
    public function delete(mixed $id): bool
    {
        $hs = $this->model->findOrFail($id);
        return (bool) $hs->delete();
    }
    
    public function forceDelete(mixed $id): bool
    {
       $article = $this->model->withTrashed()->findOrFail($id);
       $image = $article->image;

       $deleted = (bool) $article->forceDelete();

       if ($deleted && !empty($image)) {
           UploadHelper::deleteFile($image);
       }

       return $deleted;
    }
    
    public function restore(mixed $id): bool
    {
        return $this->model->onlyTrashed()->findOrFail($id)->restore(); 
    }
    
    public function trash(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->onlyTrashed()->with(['category', 'author']);
        $query = QueryFilterHelper::applyFilters($query, $filters);

        $perPage = (int) Arr::get($filters, 'per_page', 15);
        return $query->paginate($perPage);
    }

    protected function isUuid(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        return Str::isUuid($value);
    }
}