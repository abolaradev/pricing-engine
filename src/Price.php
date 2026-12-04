<?php

namespace Abolaradev\Price;

use Abolaradev\Price\Enums\Currency;
use Abolaradev\Price\Services\NumericInputValidator;
use Abolaradev\Price\Services\PriceCalculations;
use Brick\Math\RoundingMode;
use Brick\Money\Context\CustomContext;
use Brick\Money\Money;

class Price
{    
    /**
     * Create a new price calculation instance.
     *
     * @param mixed $amount The initial price amount. 
     * @param mixed $currency The currency used for the calculation.
     * 
     * @throws \Abolaradev\Price\Exceptions\InvalidNumericInputException If the given value is not a valid numeric or percentage input.
     * 
     * @return \Abolaradev\Price\Services\PriceCalculations
     */
    public function of(mixed $amount , ?Currency $currency = null): PriceCalculations
    {
        $amount = NumericInputValidator::validate($amount);
        $currency = is_null($currency) ? config('price.currency') : $currency;
        $scale = config('price.scale');
        $rounding_mode = config('price.rounding_mode');
        $amount = Money::of(
            amount: $amount,
            currency: $currency->value,
            context: new CustomContext($scale),
            roundingMode: $rounding_mode
        );

        return app(PriceCalculations::class,[
            'amount' => $amount
        ]);
    }
}
