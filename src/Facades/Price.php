<?php

namespace Abolaradev\Price\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Abolaradev\Price\Price
 */
class Price extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Abolaradev\Price\Price::class;
    }
}
