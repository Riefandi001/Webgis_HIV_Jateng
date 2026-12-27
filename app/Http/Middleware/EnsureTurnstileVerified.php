<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTurnstileVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('verifikasi') || $request->is('up')) {
            return $next($request);
        }

        if ($request->session()->get('turnstile_verified') === true) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Silakan selesaikan verifikasi keamanan terlebih dahulu.',
            ], Response::HTTP_FORBIDDEN);
        }

        return redirect()->guest(route('turnstile.show'));
    }
}
