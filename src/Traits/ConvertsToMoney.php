<?php

namespace Abolaradev\Price\Traits;

use Abolaradev\Price\Enums\Currency;
use Abolaradev\Price\Services\CurrencyManager;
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
     * @param string|Currency $currency The currency code.
     * @param int $scale The number of decimal places.
     * @param RoundingMode $roundingMode The rounding mode used during conversion.
     *
     * @return Money
     */
    protected function toMoney(
        int|string $amount, 
        string|Currency $currency,
        int $scale,
        RoundingMode $roundingMode
    ): Money
    {
     
        // Convert the package currency enum to its corresponding currency code.
        if ($currency instanceof Currency) {
            $currency = $currency->value;
        }

        // Resolve the currency code to its registered custom currency instance.
        if (is_string($currency) && CurrencyManager::has($currency)) {
            $currency = CurrencyManager::use($currency);
        }

        return Money::of(
            amount: $amount,
            currency: $currency,
            context: new CustomContext($scale),
            roundingMode: $roundingMode
        );
    }
}