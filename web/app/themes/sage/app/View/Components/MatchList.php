<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Matches;

class MatchList extends Component
{
    public int $size;
    public $matches;

    /**
     * Create a new component instance.
     */
    public function __construct(int $size = 5)
    {
        $this->size = $size;
        $this->matches = Matches::with(['competition', 'hometeam', 'awayteam'])->latest()->limit($size)->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.match-list');
    }
}
