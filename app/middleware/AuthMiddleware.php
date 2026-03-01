<?php

namespace App\Middleware;

/**
 * Role-based auth checks. Use require_auth() and require_guest() in helpers
 * from controllers instead of middleware for this core-PHP setup.
 */
class AuthMiddleware
{
    public static function guest(): void
    {
        require_guest();
    }

    public static function auth(?string $role = null): void
    {
        require_auth($role);
    }
}
