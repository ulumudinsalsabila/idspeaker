<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $userRole = auth()->user()->role->role_name ?? null;

        if ($userRole && in_array($userRole, $roles)) {
            return $next($request);
        }

        return redirect('/')->withErrors(['access' => 'You do not have permission to access this page.']);
    }
}
