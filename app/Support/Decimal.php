<?php

namespace App\Support;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Brick\Math\Exception\MathException;

/**
 * Decimal wrapper for precise decimal calculations
 * Using Brick\Math for high precision arithmetic
 */
class Decimal
{
    private BigDecimal $value;

    private function __construct(BigDecimal $value)
    {
        $this->value = $value;
    }

    /**
     * Create Decimal from string or numeric value
     */
    public static function of(string|int|float $value): self
    {
        if (is_float($value)) {
            // Convert float to string to avoid precision loss
            $value = number_format($value, 18, '.', '');
        }

        return new self(BigDecimal::of($value));
    }

    /**
     * Create Decimal from zero
     */
    public static function zero(): self
    {
        return new self(BigDecimal::zero());
    }

    /**
     * Create Decimal from one
     */
    public static function one(): self
    {
        return new self(BigDecimal::one());
    }

    /**
     * Add another Decimal
     */
    public function add(self|string|int|float $other): self
    {
        $other = $other instanceof self ? $other->value : BigDecimal::of($other);
        return new self($this->value->plus($other));
    }

    /**
     * Subtract another Decimal
     */
    public function sub(self|string|int|float $other): self
    {
        $other = $other instanceof self ? $other->value : BigDecimal::of($other);
        return new self($this->value->minus($other));
    }

    /**
     * Multiply by another Decimal
     */
    public function mul(self|string|int|float $other): self
    {
        $other = $other instanceof self ? $other->value : BigDecimal::of($other);
        return new self($this->value->multipliedBy($other));
    }

    /**
     * Divide by another Decimal
     */
    public function div(self|string|int|float $other, ?int $scale = null): self
    {
        $other = $other instanceof self ? $other->value : BigDecimal::of($other);
        
        if ($scale !== null) {
            return new self($this->value->dividedBy($other, $scale, RoundingMode::HALF_UP));
        }
        
        return new self($this->value->dividedBy($other, null, RoundingMode::HALF_UP));
    }

    /**
     * Round to specified decimal places
     */
    public function round(int $scale = 2, ?int $roundingMode = null): self
    {
        $mode = $roundingMode ?? RoundingMode::HALF_UP;
        return new self($this->value->toScale($scale, $mode));
    }

    /**
     * Compare with another Decimal
     * Returns: -1 if less, 0 if equal, 1 if greater
     */
    public function compareTo(self|string|int|float $other): int
    {
        $other = $other instanceof self ? $other->value : BigDecimal::of($other);
        return $this->value->compareTo($other);
    }

    /**
     * Check if greater than
     */
    public function isGreaterThan(self|string|int|float $other): bool
    {
        return $this->compareTo($other) > 0;
    }

    /**
     * Check if greater than or equal
     */
    public function isGreaterThanOrEqualTo(self|string|int|float $other): bool
    {
        return $this->compareTo($other) >= 0;
    }

    /**
     * Check if less than
     */
    public function isLessThan(self|string|int|float $other): bool
    {
        return $this->compareTo($other) < 0;
    }

    /**
     * Check if less than or equal
     */
    public function isLessThanOrEqualTo(self|string|int|float $other): bool
    {
        return $this->compareTo($other) <= 0;
    }

    /**
     * Check if equal
     */
    public function isEqualTo(self|string|int|float $other): bool
    {
        return $this->compareTo($other) === 0;
    }

    /**
     *拆 get maximum of two Decimals
     */
    public static function max(self|string|int|float $a, self|string|int|float $b): self
    {
        $a = $a instanceof self ? $a : self::of($a);
        $b = $b instanceof self ? $b : self::of($b);
        
        return $a->isGreaterThanOrEqualTo($b) ? $a : $b;
    }

    /**
     * Get minimum of two Decimals
     */
    public static function min(self|string|int|float $a, self|string|int|float $b): self
    {
        $a = $a instanceof self ? $a : self::of($a);
        $b = $b instanceof self ? $b : self::of($b);
        
        return $a->isLessThanOrEqualTo($b) ? $a : $b;
    }

    /**
     * Get absolute value
     */
    public function abs(): self
    {
        return new self($this->value->abs());
    }

    /**
     * Get string representation
     */
    public function toString(): string
    {
        return $this->value->toPlainString();
    }

    /**
     * Get numeric value (float, but should be avoided)
     */
    public function toFloat(): float
    {
        return (float) $this->value->toScale(18, RoundingMode::HALF_UP)->toPlainString();
    }

    /**
     * Get string representation (magic method)
     */
    public function __toString(): string
    {
        return $this->toString();
    }

    /**
     * Get BigDecimal instance (for advanced operations)
     */
    public function toBigDecimal(): BigDecimal
    {
        return $this->value;
    }
}

