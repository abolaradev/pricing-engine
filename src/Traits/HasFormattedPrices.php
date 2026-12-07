<?php

namespace Abolaradev\Price\Traits;

use Abolaradev\Price\Facades\Price;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasFormattedPrices
{    
    /**
     * Get the formatted price attribute.
     *
     * @return Attribute
     */
    protected function formattedAmount(): Attribute
    {
        return Attribute::get(
            fn ($value) => Price::of($value)->getFormattedAmount()
        );
    }
}