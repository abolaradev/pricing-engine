<?php

namespace Abolaradev\Price\Traits;

use Brick\Math\BigDecimal;

trait ConvertsPercentageToDecimal
{
    /**
     * Convert a percentage value into its decimal representation.
     *
     * @param string $value The percentage value.
     *
     * @return string
     */
    protected function toPercent(string $value): string
    {
        return  BigDecimal::of(str_replace('%', '', $value))
                          ->dividedBy('100', 10)
                          ->__toString();
    }
}