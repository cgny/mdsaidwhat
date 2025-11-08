<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If not logged in, skip (auth middleware handles this)
        if (!$user) {
            return $next($request);
        }

        // Allow 2FA endpoints themselves
        if ($request->is('api/v1/auth/2fa/*')) {
            return $next($request);
        }

        // Require 2FA
        if (!$request->session()->get('2fa_passed')) {
            return response()->json(['message' => 'Two-factor verification required'], 423);
        }

        return $next($request);
    }
}
