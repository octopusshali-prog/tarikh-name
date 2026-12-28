<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthOrNotFound
{
    public function handle(Request $request, Closure $next): Response
    {
        // اگر کاربر لاگین نکرده باشه، 404 بده
        if (!auth()->check()) {
            abort(404);
        }

        return $next($request);
    }
}
