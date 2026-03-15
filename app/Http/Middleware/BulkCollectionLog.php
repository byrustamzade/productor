<?php

namespace App\Http\Middleware;

use Closure;

class BulkCollectionLog
{
    public function handle($request, Closure $next)
    {
        return $next($request);
    }
}
