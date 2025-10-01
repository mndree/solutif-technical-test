<?php

// Deprecated. Kept for backward compatibility; no longer used now that Sanctum is enabled.

namespace App\Http\Middleware;

use App\Models\UserToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $bearer = $request->bearerToken();

        if (!$bearer) {
            return response()->json(['message' => 'Token missing'], 401);
        }

        $token = UserToken::where('token', hash('sha256', $bearer))
            ->where('expires_at', '>', now())
            ->first();

        if (!$token) {
            return response()->json(['message' => 'Token invalid or expired'], 401);
        }

        // Attach user to request
        $request->setUserResolver(fn () => $token->user);

        return $next($request);
    }
}


