<?php

namespace Abolaradev\Price;

use Abolaradev\Price\Services\NumericInputValidator;
use Abolaradev\Price\Services\PriceCalculations;
use Abolaradev\Price\Services\PriceOptions;

/**
 *
 * Provides the main entry point for creating price options
 * and initializing price calculations.
 */
class Price
{
    /**
     * Create a new price options instance.
     *
     * Validates the given amount and creates a PriceOptions
     * instance with the default configuration.
     *
     * @param mixed $amount The initial price amount.
     * @return PriceOptions
     *
     * @throws \Abolaradev\Price\Exceptions\InvalidNumericInputException
     */
    public function of(mixed $amount): PriceOptions
    {
        $amount = NumericInputValidator::validate($amount);

        return app(PriceOptions::class, [
            'amount' => $amount
        ]);
    }

    /**
     * Initialize the price calculation process.
     *
     * Creates a PriceCalculations instance using the provided
     * price options.
     *
     * @param PriceOptions $priceOptions The price configuration options.
     * @return PriceCalculations
     */
    public function calculate(PriceOptions $priceOptions): PriceCalculations
    {
        return app(PriceCalculations::class, [
            'priceOptions' => $priceOptions->toArray()
        ]);
    }
}
