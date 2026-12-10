<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('gps', 'gps/*')) {
            return $next($request);
        }

        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role !== 'student') {
                return redirect('/'.$user->role.'/dashboard');
            }
        }

        return $next($request);
    }
}
