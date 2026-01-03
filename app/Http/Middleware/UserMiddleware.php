<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
       if (Auth::guard('web')->check()) {
            return $next($request);
        }

        session()->put('url.intended', url()->current());
        return redirect()->route('user.login')->with('error', 'Login sebagai user terlebih dahulu.');
    }
}