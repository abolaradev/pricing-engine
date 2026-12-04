<?php

namespace Abolaradev\Price;

use Abolaradev\Price\Enums\Currency;
use Abolaradev\Price\Services\NumericInputValidator;
use Abolaradev\Price\Services\PriceCalculations;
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
        $amount = Money::of(
            amount: $amount,
            currency: $currency->value,
            context: new CustomContext(10)
        );

        return app(PriceCalculations::class,[
            'amount' => $amount
        ]);
    }
}
