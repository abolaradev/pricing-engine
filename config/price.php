<?php

use Abolaradev\Price\Enums\Currency;
use Brick\Math\RoundingMode;

return [
    /*
    |--------------------------------------------------------------------------
    | Default Currency
    |--------------------------------------------------------------------------
    |
    | The default currency used for price calculations.
    |
    */

    'currency' => Currency::USD,

    /*
    |--------------------------------------------------------------------------
    | Price Scale
    |--------------------------------------------------------------------------
    |
    | The number of decimal places used to represent monetary values.
    |
    */

    'scale' => 2,

    /*
    |--------------------------------------------------------------------------
    | Rounding Mode
    |--------------------------------------------------------------------------
    |
    | The rounding mode applied when monetary values require rounding.
    |
    */

    'rounding_mode' => RoundingMode::HalfCeiling,

    /*
    |--------------------------------------------------------------------------
    | Formatting Locale
    |--------------------------------------------------------------------------
    |
    | The locale used to format monetary values.
    | Defaults to the application's current locale.
    |
    */

    'format_to_locale' => app()->getLocale()
];