<?php

namespace App\Interfaces\Service;

use App\Interfaces\BaseInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * ServiceInterface
 *
 * Extend BaseInterface (project base) and add service-specific contracts.
 */
interface ServiceInterface extends BaseInterface
{
    public function trashWithFilters(array $filters = []): LengthAwarePaginator;

    public function restore(string $id): void;

    public function forceDelete(string $id): void;

    public function findBySlug(string $slug);

    public function findWithTrashed(string $id);

    public function getAll();

    public function getWithFilters(array $filters = []): LengthAwarePaginator;
}
