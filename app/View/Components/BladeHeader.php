<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Log;

class BladeHeader extends Component
{
    public $headerTitle;

    public function __construct($title = 'PMS')
    {
        $this->headerTitle = $title;
        // Log::info("BladeHeader title resolved: {$this->headerTitle}");
    }

    public function render()
    {
        return view('components.blade-header');
    }
}