<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** The page the form was sent from, if it is on this site; otherwise the given fallback. */
    protected function previousUrl(string $fallback): string
    {
        $prev = url()->previous();

        return parse_url($prev, PHP_URL_HOST) === request()->getHost() ? strtok($prev, '#') : $fallback;
    }
}
