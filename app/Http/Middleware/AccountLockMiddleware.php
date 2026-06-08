<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccountLockMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isLocked()) {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been locked due to too many login attempts. Please try again later.']);
        }

        return $next($request);
    }
}
