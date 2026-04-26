<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): mixed
    {
        $plainToken = $request->bearerToken();

        if (! $plainToken) {
            return new JsonResponse(['message' => 'Token no proporcionado.'], 401);
        }

        $token = ApiToken::with('user')
            ->where('token_hash', hash('sha256', $plainToken))
            ->first();

        if (! $token || ! $token->user) {
            return new JsonResponse(['message' => 'Token inválido.'], 401);
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            $token->delete();
            return new JsonResponse(['message' => 'Token expirado.'], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();

        app('auth')->setUser($token->user);
        $request->setUserResolver(fn () => $token->user);
        $request->attributes->set('api_token_model', $token);

        return $next($request);
    }
}
