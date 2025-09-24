<?php

namespace App\Http\Handler;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CategoryHandler
{
    protected CategoryRepositoryInterface $repo;

    public function __construct(CategoryRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }



    public function create(array $data): Category
    {
        DB::beginTransaction();
        try {
            $category = $this->repo->store($data);

            Cache::forget('categories_all');
            DB::commit();

            Log::info('Category created', ['id' => $category->id]);

            return $category;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Category create failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function update(mixed $id, array $data): Category
    {
        DB::beginTransaction();
        try {
            $updated = $this->repo->update($id, $data);
            Cache::forget('categories_all');
            DB::commit();

            return $updated;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Category update failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function delete(mixed $id): bool
    {
        DB::beginTransaction();
        try {
            $activeRelations = $this->repo->checkRelations($id);
            if (!empty($activeRelations)) {
                $relations = implode(', ', $activeRelations);
                throw new \Exception("Kategori tidak dapat dihapus karena masih memiliki relasi dengan: {$relations}");
            }
            $result = $this->repo->delete($id);
            Cache::forget('categories_all');
            DB::commit();

            Log::info('Kategori dihapus', ['id' => $id]);
            return $result;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Hapus kategori gagal: ' . $e->getMessage());
            throw $e;
        }
    }
    public function forceDelete(mixed $id): bool
    {
        DB::beginTransaction();
        try {
            $result = $this->repo->forceDelete($id);
            Cache::forget('categories_all');
            DB::commit();

            Log::info('Category force deleted', ['id' => $id]);
            return $result;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Category force delete failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function restore(mixed $id): bool
    {
        DB::beginTransaction();
        try {
            $result = $this->repo->restore($id);
            Cache::forget('categories_all');
            DB::commit();

            Log::info('Category restored', ['id' => $id]);
            return $result;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Category restore failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
