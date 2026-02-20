<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        // optional safety (kalau ada kolom role di tabel admins)
        if ((Auth::guard('admin')->user()->role ?? null) !== 'admin') {
            Auth::guard('admin')->logout();
            abort(403, 'KAMU TIDAK PUNYA AKSES ADMIN.');
        }

        return $next($request);
    }
}
