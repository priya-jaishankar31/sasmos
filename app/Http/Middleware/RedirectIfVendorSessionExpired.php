<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfVendorSessionExpired
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('vendor')->check()) {
            return redirect('/vendor/login');
        }

        return $next($request);
    }
}
