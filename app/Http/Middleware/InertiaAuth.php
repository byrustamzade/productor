<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Closure;

class InertiaAuth
{
    public function handle(Request $request, Closure $next)
    {
        $userLogged = Auth::check();

        if (!$userLogged && !$request->expectsJson() && $request->inertia()) {
            abort(409, '', ['X-Inertia-Location' => url()->route('voyager.login')]);
        } else if (Auth::guest()) {
            $urlLogin = route('voyager.login');
            return redirect()->guest($urlLogin);
        }

        return $next($request);
    }
}
