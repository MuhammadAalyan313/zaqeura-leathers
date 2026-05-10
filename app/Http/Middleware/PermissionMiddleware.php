<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
public function handle(Request $request, Closure $next, ...$permissions)
{
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    if (!$user->hasPermission($permissions)) {
        abort(403, 'Unauthorized - Permission required');
    }

    return $next($request);
}
}
