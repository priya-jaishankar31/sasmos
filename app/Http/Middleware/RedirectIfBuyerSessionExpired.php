<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfBuyerSessionExpired
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('buyer')->check()) {
            return redirect('/buyer/login');
        }

        return $next($request);
    }
}
