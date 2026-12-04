<?php

namespace Abolaradev\Price;

use Abolaradev\Price\Enums\Currency;
use Abolaradev\Price\Services\PriceCalculations;
use Brick\Money\Money;

class Price
{    
    /**
     * Create a new price calculation instance.
     *
     * @param int $amount The initial price amount. 
     * @param mixed $currency The currency used for the calculation.
     * 
     * @return PriceCalculations
     */
    public function of(int $amount , ?Currency $currency = null): PriceCalculations
    {
        $currencyCode = is_null($currency) ? config('price.currency') : $currency;
        $currency = $currencyCode->value;
        $amount = Money::of(
            amount: $amount,
            currency: $currency,
        );

        return app(PriceCalculations::class,[
            'amount' => $amount
        ]);
    }
}
