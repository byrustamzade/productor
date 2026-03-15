<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Laravel\Passport\Exceptions\InvalidAuthTokenException;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param \Illuminate\Http\Request $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            if ($request->hasHeader('Authorization')) {
                $response = ['error' => "Wrong token. Please login correctly."];
                return response()->json($response, 401);
            }
            return redirect('/proudmin');
        }

        if ($request->hasHeader('Authorization')) {
            throw new InvalidAuthTokenException("Wrong token. Please login correctly.", 401);
        }
    }
}
