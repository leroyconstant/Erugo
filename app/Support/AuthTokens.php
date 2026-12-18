<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthTokens
{
    public const REFRESH = 'refresh';
    public const FROM_SSO = 'sso';

    /**
     * Issue a refresh token. It's marked as one, so the refresh endpoints can
     * tell it apart from a 60-minute access token. A session that started
     * with SSO is marked too, so a two-factor policy, which doesn't apply to
     * SSO, doesn't end it at the next refresh.
     */
    public static function issueRefreshToken(User $user, int $minutes, bool $fromSso = false): string
    {
        $claims = ['typ' => self::REFRESH];
        if ($fromSso) {
            $claims['via'] = self::FROM_SSO;
        }

        $token = Auth::setTTL($minutes)->claims($claims)->tokenById($user->id);

        // Inline claims and the TTL stay on the JWT instance, so put them back
        // or the next token made in this request would be a refresh token too.
        Auth::claims([]);
        Auth::setTTL((int) config('jwt.ttl'));

        return $token;
    }

    /**
     * Whether a token payload was issued with the user's current
     * token_version. Tokens from before token_version existed carry no "tv"
     * claim and count as version 0.
     */
    public static function payloadIsCurrent($payload, User $user): bool
    {
        $version = self::claim($payload, 'sv');
        return (int) (self::claim($payload, 'tv') ?? 0) === (int) ($user->token_version ?? 0)
            && is_string($version)
            && hash_equals($user->sessionVersion(), $version);

    }

    /**
     * Whether a token payload is a refresh token. Refresh tokens issued
     * before they were marked are recognised by lasting longer than an
     * access token.
     */
    public static function payloadIsRefreshToken($payload): bool
    {
        return self::payloadKind($payload) === 'refresh';
    }

    /**
     * The user a refresh token belongs to, or null if it isn't a valid,
     * current refresh token.
     */
    public static function userFromRefreshToken(?string $token): ?User
    {
        if (!$token) {
            return null;
        }

        try {
            $payload = Auth::setToken($token)->getPayload();
        } catch (\Throwable $e) {
            return null;
        }

        if (!self::payloadIsRefreshToken($payload)) {
            return null;
        }

        $user = User::find(self::claim($payload, 'sub'));

        if (!$user || !self::payloadIsCurrent($payload, $user)) {
            return null;
        }

        return $user;
    }

    /**
     * Whether a refresh token belongs to a session that started with SSO.
     * Tokens from before this was recorded count as password sessions.
     */
    public static function refreshTokenIsFromSso(?string $token): bool
    {
        if (!$token) {
            return false;
        }

        try {
            $payload = Auth::setToken($token)->getPayload();
        } catch (\Throwable $e) {
            return false;
        }

        return self::claim($payload, 'via') === self::FROM_SSO;
    }

    /**
     * The user a token belongs to, for code that reads a token itself rather
     * than through the auth guard (the tusd hooks). Null if the token is
     * invalid or was issued before the user's last password change.
     */
    public static function userFromToken(?string $token, array $kinds = ['access']): ?User
    {
        if (!$token) {
            return null;
        }

        try {
            $payload = Auth::setToken($token)->getPayload();
        } catch (\Throwable $e) {
            return null;
        }

        $user = User::find(self::claim($payload, 'sub'));

        if (!$user || !$user->active || !self::payloadIsCurrent($payload, $user)
            || !in_array(self::payloadKind($payload), $kinds, true)) {
            return null;
        }

        return $user;
    }

    public static function payloadKind($payload): string
    {
        $kind = self::claim($payload, 'typ') ?? self::claim($payload, 'kind') ?? 'access';
        return $kind === 'guest' ? 'invite' : (string) $kind;
    }

    private static function claim($payload, string $name)
    {
        if (is_array($payload)) {
            return $payload[$name] ?? null;
        }

        return $payload->get($name);
    }
}
