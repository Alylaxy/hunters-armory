<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class footer extends Component
{
    /**
     * Create a new component instance.
     */
    public string $company;
    public int $year;

    public function __construct(string $company = 'Hunters Armory', int $year = null)
    {
        $this->company = $company;
        $this->year = $year ?? (int) date('Y');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.footer');
    }
}
