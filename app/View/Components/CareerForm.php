<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CareerForm extends Component
{
    public string $action;
    public $career;
    /**
     * Create a new component instance.
     */
    public function __construct(
       string $action,
        $career = null
    ) {
        $this->action = $action;
        $this->career = $career;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.career-form');
    }
}
