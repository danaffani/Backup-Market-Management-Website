<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AuthOrLocalAdmin
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() || Auth::guard('local_admin')->check()) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}