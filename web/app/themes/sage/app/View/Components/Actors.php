<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Actor;

class Actors extends Component
{
     public $actors;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->actors = Actor::with('trans')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.actors', [
            'actors' => $this->actors
        ]);
    }
}
