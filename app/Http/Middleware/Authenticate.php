<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // If the request is an API request, return null (no redirect)
        if ($request->is('api/*') || $request->expectsJson()) {
            return null;
        }

        // Optional: For web routes only, you can redirect to a web login page
        return route('login'); 
    }
}
