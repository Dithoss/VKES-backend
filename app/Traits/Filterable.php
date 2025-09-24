<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

trait Filterable
{
    protected function applyFilters(Builder $query, array $filters = []): Builder
    {
        // published filter
        if (isset($filters['published']) && $filters['published'] !== '') {
            $val = filter_var($filters['published'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            // fallback kalau filter_var gagal (misalnya input = 0 string)
            $val = is_null($val) ? (int) $filters['published'] : (int) $val;

            $query->where('published', $val);
        }


        // search harus AND dengan kondisi di atas
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        // created_at from
        if (!empty($filters['created_from'])) {
            $query->whereDate('created_at', '>=', $filters['created_from']);
        }

        // published_at from
        if (!empty($filters['published_from'])) {
            $query->whereDate('published_at', '>=', $filters['published_from']);
        }

        // sort
        $sort = Arr::get($filters, 'sort', 'desc');
        $query->orderBy('created_at', in_array(strtolower($sort), ['asc', 'desc']) ? $sort : 'desc');

        return $query;
    }
}
