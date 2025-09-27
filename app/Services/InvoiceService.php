<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    /**
     * Get invoice counts by status for a user.
     */
    public function getCountsByStatus(int $userId = null): array
    {
        $userId = $userId ?? auth()->id();

        return Invoice::select('status', DB::raw('COUNT(*) as total'))
            ->where('assigned_to', $userId)
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Get invoice totals (sums of amounts) by status for a user.
     */
    public function getTotalsByStatus(int $userId = null): array
    {
        $userId = $userId ?? auth()->id();

        return Invoice::select('status', DB::raw('SUM(paid) as total_amount'))
            ->where('assigned_to', $userId)
            ->groupBy('status')
            ->pluck('total_amount', 'status')
            ->toArray();
    }

    /**
     * Get all invoice stats for a user.
     */
    public function getStats(int $userId = null): array
    {
        $userId = $userId ?? auth()->id();

        return [
            'counts' => $this->getCountsByStatus($userId),
            'totals' => $this->getTotalsByStatus($userId),
        ];
    }
}
