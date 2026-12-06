<?php

namespace Abolaradev\Price\Traits;

use Brick\Math\RoundingMode;
use Brick\Money\Context\CustomContext;
use Brick\Money\Money;

/**
 * Provides functionality for converting numeric values into Money objects.
 */
trait ConvertsToMoney
{
    /**
     * Convert an amount into a Money instance.
     *
     * @param int|string $amount The monetary amount.
     * @param string $currency The currency code.
     * @param int $scale The number of decimal places.
     * @param RoundingMode $roundingMode The rounding mode used during conversion.
     *
     * @return Money
     */
    protected function toMoney(
        int|string $amount, 
        string $currency,
        int $scale,
        RoundingMode $roundingMode
    ): Money
    {
        return Money::of(
            amount: $amount,
            currency: $currency,
            context: new CustomContext($scale),
            roundingMode: $roundingMode
        );
    }
}