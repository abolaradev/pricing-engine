<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Enums\NumericInputMode;
use Abolaradev\Price\Enums\PriceOperationDirection;
use Abolaradev\Price\Enums\PriceOperationType;

/**
 * Provides methods for applying price calculations and adjustments.
 *
 * Each operation can specify its calculation mode to determine
 * which price serves as the basis for percentage-based calculations.
 */
class PriceCalculations extends AbstractPriceInteractions
{
    /**
     * Apply a price adjustment and update the corresponding breakdown component.
     *
     * Validates the input value, converts percentage values into monetary amounts
     * based on the base price, and applies the adjustment according to its direction.
     *
     * @param PriceOperationType|string $priceOperationType The type or identifier of the price operation.
     * @param mixed $value The numeric or percentage adjustment value.
     * @param PriceOperationDirection $priceOperationDirection The direction of the adjustment.
     *
     * @return static
     *
     * @throws InvalidNumericInputException If the input value is invalid.
     */
    private function applyAdjustment(
        PriceOperationType|string $priceOperationType,
        mixed $value,
        PriceOperationDirection $priceOperationDirection,
    ): static
    {
        $value = NumericInputValidator::validate(
            value: $value,
            mode: NumericInputMode::BOTH
        );

        if (str_ends_with($value, '%')) {
            $toDecimal =PercentageFormatter::toDecimal($value);
            $value = $this->basePrice->multipliedBy($toDecimal, $this->roundingMode);
        } else {
            $value = $this->toMoney(
                amount: $value,
                currency: $this->basePrice->getCurrency(),
                scale: $this->basePrice->getAmount()->getScale(),
                roundingMode: $this->roundingMode
            );
        }

        $this->operationAmount = match ($priceOperationDirection) {
            PriceOperationDirection::INCREASE => $this->operationAmount->plus($value),
            PriceOperationDirection::DECREASE => $this->operationAmount->minus($value)
        };

        $this->addToPriceBreakdownCollection($priceOperationType, $value);

        return $this;
    }
    
    /**
     * Apply a tax to the price.
     *
     * @param mixed $value The tax amount or percentage.
     * 
     * @return static
     */
    public function tax(mixed $value): static 
    {
        return $this->applyAdjustment(
            priceOperationType: PriceOperationType::TAX,
            value: $value,
            priceOperationDirection: PriceOperationDirection::INCREASE,
        );
    }

    /**
     * Apply a fee to the price.
     *
     * @param mixed $value The fee amount or percentage.
     * 
     * @return static
     */
    public function fee(mixed $value): static 
    {
        return $this->applyAdjustment(
            priceOperationType: PriceOperationType::FEE,
            value: $value,
            priceOperationDirection: PriceOperationDirection::INCREASE,
        );
    }

    /**
     * Apply shipping costs to the price.
     *
     * @param mixed $value The shipping cost amount or percentage.
     * 
     * @return static
     */
    public function shippingCost(mixed $value): static 
    {
        return $this->applyAdjustment(
            priceOperationType: PriceOperationType::SHIPPING_COST,
            value: $value,
            priceOperationDirection: PriceOperationDirection::INCREASE,
        );
    }

    /**
     * Apply a discount to the price.
     *
     * @param mixed $value The discount amount or percentage.
     * 
     * @return static
     */
    public function discount(mixed $value): static 
    {
        return $this->applyAdjustment(
            priceOperationType: PriceOperationType::DISCOUNT,
            value: $value,
            priceOperationDirection: PriceOperationDirection::INCREASE,
        );
    }

    /**
     * Apply a custom price increase.
     *
     * @param string $key The key identifying the price operation.
     * @param mixed $value The increase amount or percentage.
     * 
     * @return static
     */
    public function increase(string $key,mixed $value): static 
    {
        return $this->applyAdjustment(
            priceOperationType: $key,
            value: $value,
            priceOperationDirection: PriceOperationDirection::INCREASE,
        );
    }

    /**
     * Apply a custom price decrease.
     *
     * @param string $key The key identifying the price operation.
     * @param mixed $value The decrease amount or percentage.
     * 
     * @return static
     */
    public function decrease(string $key,mixed $value): static 
    {
        return $this->applyAdjustment(
            priceOperationType: $key,
            value: $value,
            priceOperationDirection: PriceOperationDirection::DECREASE,
        );
    }
}