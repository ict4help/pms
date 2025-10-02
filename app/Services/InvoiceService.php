<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    /**
     * Get invoice counts by status for a user.
     */
    public function getCountsByStatus(int $userId = null, int $ttl = 3600): array
    {
        $userId = $userId ?? auth()->id();

        return Cache::remember("invoice_counts_user_{$userId}", $ttl, function () use ($userId) {
            return Invoice::select('status', DB::raw('COUNT(*) as total'))
                ->where('assigned_to', $userId)
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray();
        });
    }

    /**
     * Get invoice totals (sums of amounts) by status for a user.
     */
    public function getTotalsByStatus(int $userId = null, int $ttl = 3600): array
    {
        $userId = $userId ?? auth()->id();

        return Cache::remember("invoice_totals_user_{$userId}", $ttl, function () use ($userId) {
            return Invoice::select('status', DB::raw('SUM(paid) as total_amount'))
                ->where('assigned_to', $userId)
                ->groupBy('status')
                ->pluck('total_amount', 'status')
                ->toArray();
        });
    }

    /**
     * Get all invoice stats for a user.
     */
    public function getStats(int $userId = null, int $ttl = 3600): array
    {
        $userId = $userId ?? auth()->id();

        return Cache::remember("invoice_stats_user_{$userId}", $ttl, function () use ($userId, $ttl) {
            return [
                'counts' => $this->getCountsByStatus($userId, $ttl),
                'totals' => $this->getTotalsByStatus($userId, $ttl),
            ];
        });
    }
}
