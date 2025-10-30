<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Idempotency key generator and validator
 */
class IdempotencyKey
{
    /**
     * Generate a unique idempotency key
     */
    public static function generate(): string
    {
        return Str::uuid()->toString();
    }

    /**
     * Check if an idempotency key has been used
     */
    public static function exists(string $key): bool
    {
        return Cache::has("idempotency:{$key}");
    }

    /**
     * Mark an idempotency key as used
     */
    public static function markAsUsed(string $key, int $ttl = 86400): void
    {
        Cache::put("idempotency:{$key}", true, $ttl);
    }
}

