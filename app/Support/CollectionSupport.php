<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Collection;

class CollectionSupport
{
    public static function paginate(Collection $collection, int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $collection->forPage(request('page', 1), $perPage);
    }

    public static function getActiveItems(Collection $collection): Collection
    {
        return $collection->where('status', 'active')->values();
    }

    public static function filterBySearch(Collection $collection, string $search, array $attributes): Collection
    {
        return $collection->filter(function ($item) use ($search, $attributes) {
            foreach ($attributes as $attribute) {
                if (isset($item[$attribute]) && str_contains(strtolower($item[$attribute]), strtolower($search))) {
                    return true;
                }
            }
            return false;
        })->values();
    }
}