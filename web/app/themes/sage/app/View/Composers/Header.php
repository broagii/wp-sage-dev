<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

use App\Models\Competition;

class Header extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var string[]
     */
    protected static $views = [
        'sections.header',
    ];

    public function with() {

        // dd(Competition::all());
        return [
            'competitions' => Competition::all(),
        ];
    }
}
