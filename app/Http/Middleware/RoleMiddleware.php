<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = auth()->user();
        if(!$user){
            return redirect('/login');
        }
        if(!$user->roles()->whereIn('name', $roles)->exists()){
            abort(403, 'Unauthorized - Role Required');
        }   
        return $next($request);
    }
}
