<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Enums\PriceOperationDirection;
use Abolaradev\Price\Enums\PriceOperationType;

class PriceCalculations extends PriceInteractions
{
    /**
     * Add tax to the current price.
     *
     * @param mixed $value The tax amount or percentage.
     *
     * @return static
     */
    public function tax(mixed $value): static
    {
        return $this->applyAdjustment(
            key: PriceOperationType::TAX,
            value: $value,
            operation: PriceOperationDirection::INCREASE
        
        );
    }

    /**
     * Add a fee to the current price.
     *
     * @param mixed $value The fee amount or percentage.
     *
     * @return static
     */
    public function fee(mixed $value): static
    {
         return $this->applyAdjustment(
            key: PriceOperationType::FEE,
            value: $value,
            operation: PriceOperationDirection::INCREASE
        
        );
    }

    /**
     * Add profit to the current price.
     *
     * @param mixed $value The profit amount or percentage.
     *
     * @return static
     */
    public function profit(mixed $value): static
    {
        return $this->applyAdjustment(
            key: PriceOperationType::PROFIT,
            value: $value,
            operation: PriceOperationDirection::INCREASE
        
        );
    }

    /**
     * Add shipping costs to the current price.
     *
     * @param mixed $value The shipping cost amount or percentage.
     *
     * @return static
     */
    public function shippingCost(mixed $value): static
    {
        return $this->applyAdjustment(
            key: PriceOperationType::SHIPPING_COST,
            value: $value,
            operation: PriceOperationDirection::INCREASE
        
        );
    }

    /**
     * Apply a discount to the current price.
     *
     * @param mixed $value The discount amount or percentage.
     *
     * @return static
     */
    public function discount(mixed $value): static
    {
        return $this->applyAdjustment(
            key: PriceOperationType::DISCOUNT,
            value: $value,
            operation: PriceOperationDirection::INCREASE
        
        );
    }

    /**
     * Increase the current price by a specified amount or percentage.
     *
     * @param mixed $value The increase amount or percentage.
     *
     * @return static
     */
    public function increase(string $key,mixed $value): static
    {
        return $this->applyAdjustment(
            key: $key,
            value: $value,
            operation: PriceOperationDirection::INCREASE
        
        );
    }

    /**
     * Decrease the current price by a specified amount or percentage.
     *
     * @param mixed $value The decrease amount or percentage.
     *
     * @return static
     */
    public function decrease(string $key,mixed $value): static
    {
        return $this->applyAdjustment(
            key: $key,
            value: $value,
            operation: PriceOperationDirection::INCREASE
        
        );
    }
}