<?php

namespace App\Helper;

class StringHelper
{
    public static function slugInitials(string $slug): string
    {
        return implode('', array_map(
            fn ($w) => mb_strtoupper(mb_substr($w, 0, 1, 'UTF-8')),
            preg_split('/[-_]+/', $slug)
        ));
    }
}
