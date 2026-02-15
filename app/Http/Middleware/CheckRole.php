<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        
        if(!auth()->check()) {
            abort(403, "Unauthorized access");
        }

        $user= Auth()->user();

        if ($user->role === 'user' && $role === 'admin') {
            abort(403, "Unauthorized access");
        }
        if($user->role == 'admin' && $role == 'user'){
            return redirect()->route('admin');
        }
        if($user->role == 'admin' && $role == 'admin'){
            return $next($request);
        }
        if($user->role == 'user' && $role == 'user'){
            return $next($request);
        }

        abort(403, "Unauthorized access");
    }
}
