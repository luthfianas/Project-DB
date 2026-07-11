<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        \Log::debug('IsAdmin Middleware: Checking auth for ' . $request->path());
        
        // Cek apakah user sudah login
        if (!auth()->check()) {
            \Log::debug('IsAdmin Middleware: User not authenticated, redirecting to login');
            // Jika belum login, redirect ke halaman login admin
            return redirect()->route('admin.login');
        }

        \Log::debug('IsAdmin Middleware: User authenticated as ' . auth()->user()->email . ' with role ' . auth()->user()->role);
        
        // Cek apakah user memiliki role 'admin'
        if (auth()->user()->role !== 'admin') {
            \Log::debug('IsAdmin Middleware: User is not admin, aborting');
            // Jika bukan admin, tampilkan error 403
            abort(403, 'Anda tidak memiliki akses ke halaman ini. Hanya admin yang diizinkan.');
        }

        \Log::debug('IsAdmin Middleware: User has admin role, allowing access');
        return $next($request);
    }
}

