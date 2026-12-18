<?php

namespace App\Http\Middleware;

use App\Services\TokenService;
use App\Support\ApiTokens;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TusUploadAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        if (ApiTokens::looksLikeToken($token)) {
            return app(ApiTokenAuth::class)->handle($request, $next, ApiTokens::SHARES_CREATE);
        }

        $user = app(TokenService::class)->authenticate($token);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if ($user->must_change_password) {
            return response()->json(['message' => 'Password change required'], 403);
        }

        Auth::guard('api')->setUser($user);

        return $next($request);
    }
}
