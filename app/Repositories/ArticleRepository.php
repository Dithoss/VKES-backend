<?php

namespace App\Repositories;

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
    protected function applyFilters(Builder $query, array $filters = []): Builder
    {
        if (isset($filters['published']) && $filters['published'] !== '') {
            $val = filter_var($filters['published'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            $val = is_null($val) ? (int) $filters['published'] : (int) $val;
            $query->where('published', $val);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['created_from'])) {
            $query->whereDate('created_at', '>=', $filters['created_from']);
        }

        if (!empty($filters['published_from'])) {
            $query->whereDate('published_at', '>=', $filters['published_from']);
        }

        $allowedSorts = ['created_at', 'published_at', 'title'];
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = strtolower($filters['sort_dir'] ?? 'desc');

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }

        $query->orderBy($sortBy, $sortDir);

        return $query;
    }

    protected function baseQuery(array $params = []): Builder
    {
        $q = $this->model->newQuery()->with(['category', 'author']);

        $q->when(!empty($params['search']), function(Builder $query) use ($params) {
            $s = trim((string) $params['search']);
            $query->where(function($qb) use ($s) {
                $qb->where('title', 'like', "%{$s}%")
                ->orWhere('description', 'like', "%{$s}%");
            });
        });

        $q->when(!empty($params['category_id']), function(Builder $query) use ($params) {
            $query->where('category_id', $params['category_id']);
        });

        $q->when(!empty($params['author_id']), function(Builder $query) use ($params) {
            $query->where('user_id', $params['author_id']);
        });

        $q->when(!empty($params['created_from']) && !empty($params['created_to']), function (Builder $query) use ($params) {
            $query->whereBetween('created_at', [$params['created_from'], $params['created_to']]);
        });

        $q->when(array_key_exists('published', $params), function (Builder $query) use ($params) {
            $published = $params['published'];
            
            if (is_string($published)) {
                $published = filter_var($published, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            }
            
            if ($published !== null) {
                $query->where('published', $published);
            }
        });

        $q->when(!empty($params['published_from']) && !empty($params['published_to']), 
            function (Builder $query) use ($params) {
                $query->whereBetween('published_at', [$params['published_from'], $params['published_to']]);
            }
        );

        return $q;
    }

    public function getPublished(array $filters = []): LengthAwarePaginator
    {
        $filters['published'] = true;
        
        $query = $this->baseQuery($filters);
        $query = $this->applyFilters($query, $filters);

        $query->whereNotNull('published_at');

        $perPage = $filters['per_page'] ?? 10;
        return $query->paginate($perPage);
    }

    public function getDrafts(array $filters = []): LengthAwarePaginator
    {
        $filters['published'] = false;
        
        $query = $this->baseQuery($filters);
        $query = $this->applyFilters($query, $filters);

        $perPage = $filters['per_page'] ?? 10;
        return $query->paginate($perPage);
    }
    public function paginate(array $filters = [])
    {
        $query = $this->baseQuery($filters);
        $query = $this->applyFilters($query, $filters);

        $perPage = $filters['per_page'] ?? 10;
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
        $query = $this->applyFilters($query, $filters);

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