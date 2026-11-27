<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Middleware: EnsureManager
 * Strictly enforces Manager-only role access on the server side.
 *   - Unauthenticated guests -> redirected to login page.
 *   - Authenticated regular users -> blocked and redirected to catalog.
 * ====================================================================
 */
class EnsureManager
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()
                ->guest(route('login'))
                ->with('warning', 'Please log in to access that page or complete checkout.');
        }

        if (!Auth::user()->isManager()) {
            return redirect()
                ->route('books.index')
                ->with('error', '⛔ Access Denied: That page requires Manager administrative privileges.');
        }

        return $next($request);
    }
}
