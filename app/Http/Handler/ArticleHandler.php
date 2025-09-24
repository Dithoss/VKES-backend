<?php

namespace App\Http\Handler;

use App\Helpers\UploadHelper;
use App\Models\Article;
use App\Repositories\ArticleRepository;
use App\Services\ArticleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ArticleHandler
{
    public function __construct(
        protected ArticleRepository $repo,
        
    ) {}

    public function create(array $data): Article
    {
        $uploadedPath = null;

        DB::beginTransaction();
        try {
            if (!empty($data['image_file']) && $data['image_file'] instanceof UploadedFile) {
                $uploadedPath = UploadHelper::uploadImage($data['image_file']);
                $data['image'] = $uploadedPath;
                unset($data['image_file']);
            }

            if (!array_key_exists('description', $data)) {
                $data['description'] = null;
            }

            $data['user_id'] = auth()->id();
            $article = $this->repo->store($data);

            DB::commit();

            return $article;
        } catch (Throwable $e) {
            DB::rollBack();

            if (!empty($uploadedPath)) {
                UploadHelper::deleteFile($uploadedPath);
            }

            throw $e;
        }
    }

    public function update(string $id, array $data): Article
    {
        $uploadedPath = null;
        $oldImage = null;

        $existing = $this->repo->findById($id);
        $oldImage = $existing->image;

        DB::beginTransaction();
        try {
            if (!empty($data['image_file']) && $data['image_file'] instanceof UploadedFile) {
                $uploadedPath = UploadHelper::uploadImage($data['image_file']);
                $data['image'] = $uploadedPath;
                unset($data['image_file']);
            }

            if (!array_key_exists('description', $data)) {
                $data['description'] = $existing->description;
            }

            $article = $this->repo->update($id, $data);

            DB::commit();

            if (!empty($uploadedPath) && !empty($oldImage) && $oldImage !== $uploadedPath) {
                UploadHelper::deleteFile($oldImage);
            }

            return $article;
        } catch (Throwable $e) {
            DB::rollBack();

            if (!empty($uploadedPath)) {
                UploadHelper::deleteFile($uploadedPath);
            }

            throw $e;
        }
    }

    public function delete(string $id): bool
    {
        DB::beginTransaction();
        try {
            $result = $this->repo->delete($id);
            DB::commit();
            return $result;
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function restore(string $id): bool
    {
        DB::beginTransaction();
        try {
            $result = $this->repo->restore($id);
            DB::commit();
            return $result;
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function forceDelete(string $id): bool
    {
        DB::beginTransaction();
        try {
            $result = $this->repo->forceDelete($id);
            DB::commit();
            return $result;
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function trash(array $filters = []): LengthAwarePaginator
    {
        return $this->repo->trash($filters);
    }
       public function getPublished(array $filters = []): LengthAwarePaginator
    {
        return $this->repo->getPublished($filters);
    }

    public function getDrafts(array $filters = []): LengthAwarePaginator
    {
        return $this->repo->getDrafts($filters);
    }

    public function getPublishedBySlug(string $slug): Article
    {
        return $this->repo->findPublishedBySlug($slug);
    }

    public function publish(string $id): Article
    {
        DB::beginTransaction();
        try {
            $data = [
                'published' => true,
                'published_at' => now()
            ];

            $article = $this->repo->update($id, $data);
            DB::commit();

            return $article;
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function unpublish(string $id): Article
    {
        DB::beginTransaction();
        try {
            $data = [
                'published' => false,
                'published_at' => null
            ];

            $article = $this->repo->update($id, $data);
            DB::commit();

            return $article;
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}