<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectAdminFromProfile
{
    /**
     * If authenticated user is Admin and is visiting /profile, redirect to /admin.
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $roleName = auth()->user()->role->role_name ?? null;
            if ($roleName === 'Admin') {
                return redirect('/admin');
            }
        }

        return $next($request);
    }
}
