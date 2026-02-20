<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {

            // kalau akses /admin atau /admin/* -> login admin
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            // selain itu -> login user
            return route('login');
        }
    }
}
