<?php

namespace Abolaradev\Price\Services;

use Brick\Math\BigDecimal;

class PercentageFormatter
{
    /**
     * Convert a decimal value to a percentage string.
     */
    public static function toPercentage(int|float|string $value): string
    {
        return rtrim(
            rtrim(number_format((float) $value * 100, 2, '.', ''), '0'),
            '.'
        ) . '%';
    }

    /**
     * Convert a percentage value to its decimal representation.
     */
    public static function toDecimal(string $value): string
    {
        return BigDecimal::of(str_replace('%', '', $value))
            ->dividedBy('100', 10)
            ->__toString();
    }
}