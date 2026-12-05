<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Collections\PriceBreakdownCollection;
use Abolaradev\Price\Data\PriceBreakdown;
use Abolaradev\Price\Enums\PriceOperationDirection;
use Abolaradev\Price\Enums\PriceOperationType;
use Brick\Math\BigDecimal;
use Brick\Money\Context\CustomContext;
use Brick\Money\Money;

/**
 * Handles price adjustments and manages the price breakdown during calculations.
 */ 
class PriceInteractions
{
    /**
     * The original base price used for price calculations.
     */
    private Money $basePrice;

    /**
     * The final calculated price after applying all price adjustments.
     */
    private Money $finalPrice;

    /**
     * The price configuration options.
     *
     * @var array
     */
    private array $priceOptions;

    /**
     * The collection of price components and their breakdown.
     */
    private PriceBreakdownCollection $priceBreakdownCollection;

    /**
     * Create a new price interactions instance.
     *
     * Initializes the price using the provided options
     * and records the initial price in the breakdown collection.
     *
     * @param array $priceOptions The price configuration options.
     */
    public function __construct(array $priceOptions)
    {
        $this->priceOptions = $priceOptions;
        $this->basePrice = $this->toMoney($this->priceOptions['amount']);
        $this->finalPrice = $this->basePrice;
        $this->priceBreakdownCollection = PriceBreakdownCollection::make();
        $this->addToPriceBreakdownCollection(PriceOperationType::INITIAL_PRICE, $this->basePrice);
    }

    /**
     * Apply a price adjustment based on the specified direction.
     *
     * @param mixed $value The adjustment value or percentage.
     * @param PriceOperationDirection $operation The direction of the adjustment.
     *
     * @throws \Abolaradev\Price\Exceptions\InvalidNumericInputException If the given value is not a valid numeric or percentage input.
     *
     * @return static
     */
    protected function applyAdjustment(PriceOperationType | string $key,mixed $value,PriceOperationDirection $operation): static
    {
        $value = NumericInputValidator::validate(
            value: $value,
            withPercentageRule: true
        );


        if(str_ends_with($value, '%')){
           $value = $this->toPercent($value);
           $rounding_mode = $this->priceOptions['roundingMode'];
           $value = $this->basePrice->multipliedBy($value,$rounding_mode);
        }else{
            $value = $this->toMoney($value);
        }

        $this->finalPrice = match($operation) {
            PriceOperationDirection::INCREASE => $this->finalPrice->plus($value),
            PriceOperationDirection::DECREASE => $this->finalPrice->minus($value)
        };

        $this->addToPriceBreakdownCollection($key,$value);

        return $this;
    }

    /**
     * Convert a percentage value into its decimal representation.
     *
     * @param string $value The percentage value.
     *
     * @return string
     */
    private function toPercent(string $value): string
    {
        return  BigDecimal::of(str_replace('%', '', $value))
                          ->dividedBy('100', 10)
                          ->__toString();
    }

    /**
     * Convert the given amount into a Money instance
     * using the configured currency, scale, and rounding mode.
     *
     * @param int|string $value The amount to convert.
     * @return Money
     */
    private function toMoney(int|string $value): Money
    {
        return Money::of(
            amount: $value,
            currency: $this->priceOptions['currency']->value,
            context: new CustomContext($this->priceOptions['scale']),
            roundingMode: $this->priceOptions['roundingMode']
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
    private function addToPriceBreakdownCollection(string | PriceOperationType $key,mixed $value): void
    {
        if($key instanceof PriceOperationType){
            $key = $key->value;
        }

        $this->priceBreakdownCollection->put($key,$value);
    }

    /**
     * Add the final calculated price to the breakdown collection.
     *
     * @return void
     */
    private function finalPrice(): void
    {
        $this->addToPriceBreakdownCollection(PriceOperationType::FINAL_PRICE,$this->finalPrice);
    }

    /**
     * Get the price breakdown collection, including the final calculated price.
     *
     * @return PriceBreakdownCollection
     */
    public function breakdown(): PriceBreakdownCollection
    {
        $this->finalPrice();

        $priceBreakdownCollection = $this->priceBreakdownCollection->map(function($money){
            return app(PriceBreakdown::class,[
                'money' => $money
            ]);
        });

        return $priceBreakdownCollection;
    }
}