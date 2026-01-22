<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Keyword;

class Keywords extends Component
{
     public $keywords;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->keywords = Keyword::with('trans')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.keywords', [
            'keywords' => $this->keywords
        ]);
    }
}
