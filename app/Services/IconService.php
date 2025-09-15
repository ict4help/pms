<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class IconService
{
    /**
     * Get a single icon code by name.
     */
    public function get(string $iconcode): ?string
    {
        return $this->all()[$iconcode] ?? null;
    }

    /**
     * Get all icons as [iconcode => iconcode].
     * Cached for performance.
     */
    public function all(int $ttl = 3600): array
    {
        return Cache::remember('icons_all', $ttl, function () {
            return DB::table('icons')
                ->pluck('iconcode', 'iconcode')
                ->toArray();
        });
    }
}
