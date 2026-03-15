<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Container\Container;

class HandleCors
{
    private object $middleware;

    public function __construct(Container $container)
    {
        $middlewareClass = class_exists(\Illuminate\Http\Middleware\HandleCors::class)
            ? \Illuminate\Http\Middleware\HandleCors::class
            : \Fruitcake\Cors\HandleCors::class;

        $this->middleware = $container->make($middlewareClass);
    }

    public function handle($request, Closure $next)
    {
        return $this->middleware->handle($request, $next);
    }
}
