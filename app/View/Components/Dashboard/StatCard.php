<?php

namespace App\View\Components\Dashboard;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatCard extends Component
{
    public ?string $titleapp;
    public ?int $total;
    public array $statuses;
    public ?string $route;
    public ?string $icon;
    public ?int $active;
    public ?int $inactive;

    /**
     * Create a new component instance.
     */
    public function __construct(
        ?string $titleapp,
        ?int $total = null,
        array $statuses = [],
        ?string $route = null,
        ?string $icon = null,
        ?int $active = null,
        ?int $inactive = null,
    ) {
        $this->titleapp = $titleapp;
        $this->total = $total;
        $this->statuses = $statuses;
        $this->route = $route;
        $this->icon = $icon;
        $this->active = $active;
        $this->inactive = $inactive;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard.stat-card');
    }
}
