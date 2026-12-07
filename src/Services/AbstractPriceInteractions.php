<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Collections\PriceBreakdownCollection;
use Abolaradev\Price\Contracts\HasPrice;
use Abolaradev\Price\Data\PriceBreakdown;
use Abolaradev\Price\Enums\PriceOperationType;
use Abolaradev\Price\Traits\ConvertsPercentageToDecimal;
use Abolaradev\Price\Traits\ConvertsToMoney;
use Brick\Math\RoundingMode;
use Brick\Money\Money;
use Closure;

/**
 * Provides shared functionality for price interactions and calculations.
 *
 * Handles monetary values, percentage conversions, and price breakdowns
 * used by selling price and price calculation services.
 */
abstract class AbstractPriceInteractions implements HasPrice
{
    use ConvertsToMoney, ConvertsPercentageToDecimal;

    /**
     * The original price before applying any adjustments.
     */
    protected Money $basePrice;

    /**
     * The monetary amount resulting from price operations.
     */
    protected Money $operationAmount;

    /**
     * The final calculated price.
     */
    protected Money $finalPrice;

    /**
     * The rounding mode used for monetary calculations.
     */
    protected RoundingMode $roundingMode;

    /**
     * The collection of price components and their breakdown.
     */
    protected PriceBreakdownCollection $priceBreakdownCollection;

    /**
     * Create a new price interaction instance.
     *
     * Initializes the base price, rounding mode, operation amount,
     * and price breakdown collection.
     *
     * @param PriceBreakdown $priceBreakdown The initial price breakdown.
     */
    public function __construct(PriceBreakdown $priceBreakdown)
    {
        $this->basePrice = $priceBreakdown->money;
        $this->roundingMode = config('price.rounding_mode');
        $this->operationAmount = $this->toMoney(
            amount: 0,
            currency: $this->basePrice->getCurrency(),
            scale: $this->basePrice->getAmount()->getScale(),
            roundingMode: $this->roundingMode
        );

        $this->priceBreakdownCollection = PriceBreakdownCollection::make();

        $this->addToPriceBreakdownCollection(
            PriceOperationType::INITIAL_PRICE,
            $this->basePrice
        );
    }

    /**
     * Add a price operation and its corresponding amount to the breakdown collection.
     *
     * @param string|PriceOperationType $key The operation identifier.
     * @param mixed $value The amount associated with the operation.
     *
     * @return void
     */
    protected function addToPriceBreakdownCollection(
        string|PriceOperationType $key,
        mixed $value
    ): void {
        if ($key instanceof PriceOperationType) {
            $key = $key->value;
        }

        $this->priceBreakdownCollection->put($key, $value);
    }

    /**
     * Convert a percentage value and execute the corresponding calculation.
     *
     * @param mixed $value The percentage value to convert.
     * @param Closure $callable The callback that performs the calculation.
     *
     * @return static
     */
    protected function calculatePercentageValues(
        mixed $value,
        Closure $callable
    ): static {
        $toPercent = $this->toPercent($value);

        $callable($toPercent);

        return $this;
    }

    /**
     * Calculate and add the final price to the breakdown collection.
     *
     * @return void
     */
    private function addFinalPrice(): void
    {
        $this->finalPrice = $this->basePrice->plus($this->operationAmount);

        $this->addToPriceBreakdownCollection(
            PriceOperationType::FINAL_PRICE,
            $this->finalPrice
        );
    }

    /**
     * Get the complete price breakdown.
     *
     * Calculates the final price and converts all monetary values
     * into PriceBreakdown instances.
     *
     * @return PriceBreakdownCollection
     */
    public function breakdown(): PriceBreakdownCollection
    {
        $this->addFinalPrice();

        return $this->priceBreakdownCollection->map(function ($money) {
            return PriceBreakdown::fromObject($money);
        });
    }
    
    /**
     * Get the price amount.
     *
     * @return string
     */
    public function getAmount(): string
    {
        return $this->breakdown()
                    ->getFinalPrice()
                    ->getAmount();
    }
    
    /**
     * Get the formatted price amount.
     *
     * @return string
     */
    public function getFormattedAmount(): string
    {
        return $this->breakdown()
                    ->getFinalPrice()
                    ->getFormattedAmount();
    }
}