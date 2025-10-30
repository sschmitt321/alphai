<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Code generator for various business codes
 */
class CodeGenerator
{
    /**
     * Generate a unique invite code
     */
    public static function inviteCode(): string
    {
        return strtoupper(Str::random(8));
    }

    /**
     * Generate a unique window code
     */
    public static function windowCode(): string
    {
        return strtoupper(Str::random(10));
    }

    /**
     * Generate a unique order code
     */
    public static function orderCode(): string
    {
        return 'FO' . strtoupper(Str::random(12));
    }

    /**
     * Generate a unique withdrawal code
     */
    public static function withdrawalCode(): string
    {
        return 'WD' . strtoupper(Str::random(12));
    }
}

