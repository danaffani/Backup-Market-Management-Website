<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocalAdminAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('local_admin')->check() || Auth::check() ) {
            return $next($request);
        }

        return redirect('/'); // Redirect to a different page if not local admin
    }
}
