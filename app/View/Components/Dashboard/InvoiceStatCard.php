<?php

namespace App\View\Components\Dashboard;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InvoiceStatCard extends Component
{
    public $invoices;
    
    /**
     * Create a new component instance.
     */
    public function __construct(array $invoices)
    {
        //
        $this->invoices = $invoices;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard.invoice-stat-card');
    }
}
