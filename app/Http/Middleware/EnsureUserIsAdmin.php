<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_admin) {
            auth()->logout();
            return redirect()->route('admin.login')->withErrors(['email' => 'This account cannot access the administration area.']);
        }

        return $next($request);
    }
}
