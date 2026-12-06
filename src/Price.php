<?php

namespace Abolaradev\Price;

use Abolaradev\Price\Data\PriceBreakdown;
use Abolaradev\Price\Services\NumericInputValidator;
use Abolaradev\Price\Services\PriceCalculations;
use Abolaradev\Price\Services\PriceOptions;
use Abolaradev\Price\Services\SellingPriceCalculator;

/**
 * Provides the main entry point for configuring prices,
 * calculating price adjustments, and determining selling prices.
 */
class Price
{
    /**
     * Create a new price options instance.
     *
     * Validates the given amount and creates a PriceOptions
     * instance using the default configuration.
     *
     * @param mixed $amount The initial price amount.
     *
     * @return PriceOptions The configured price options instance.
     *
     * @throws \Abolaradev\Price\Exceptions\InvalidNumericInputException
     *         If the given amount is invalid.
     */
    public function of(mixed $amount): PriceOptions
    {
        $amount = NumericInputValidator::validate($amount);

        return app(PriceOptions::class, [
            'amount' => $amount
        ]);
    }

    /**
     * Initialize a price calculation.
     *
     * Accepts either a numeric price or an existing PriceOptions instance,
     * converts it into a Money object, and initializes the price calculator.
     *
     * @param int|string|PriceOptions $priceOptions The initial price or its options.
     *
     * @return PriceCalculations The price calculation instance.
     */
    public function calculate(int|string|PriceOptions $priceOptions): PriceCalculations
    {
        if(!$priceOptions instanceof PriceOptions){
            $priceOptions = $this->of($priceOptions);
        }

        $money = $priceOptions->getMoney();

        return app(PriceCalculations::class,[
            'priceBreakdown' => PriceBreakdown::fromObject($money)
        ]);  
    }

    /**
     * Initialize a selling price calculation.
     *
     * Accepts either a numeric price or an existing PriceOptions instance,
     * converts it into a Money object, and initializes the selling price calculator.
     *
     * @param int|string|PriceOptions $priceOptions The base price or its options.
     *
     * @return SellingPriceCalculator The selling price calculator instance.
     */
    public function sell(int|string|PriceOptions $priceOptions): SellingPriceCalculator
    {
        if(!$priceOptions instanceof PriceOptions){
            $priceOptions = $this->of($priceOptions);
        }

        $money = $priceOptions->getMoney();

        return app(SellingPriceCalculator::class,[
            'priceBreakdown' => PriceBreakdown::fromObject($money)
        ]);       
    }
}