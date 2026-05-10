<?php

namespace App\Http\Middleware;

use Illuminate\Routing\Middleware\EnsureFrontendRequestsAreStateful as Middleware;

class EnsureFrontendRequestsAreStateful extends Middleware
{
    /**
     * The paths that should be excluded from having CSRF tokens.
     *
     * @var array
     */
    protected $except = [
        //
    ];
}