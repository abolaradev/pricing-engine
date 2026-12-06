<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Enums\NumericInputMode;
use Abolaradev\Price\Enums\PriceOperationType;
use Abolaradev\Price\Exceptions\InvalidMarginException;
use Brick\Math\BigDecimal;

class SellingPriceCalculator extends AbstractPriceInteractions
{
    /**
     * Applies a markup percentage to the base price.
     *
     * The markup amount is calculated based on the base price
     * and added to the price breakdown collection.
     *
     * @param mixed $value The markup percentage.
     * @return static
     */
    public function markup(mixed $value): static
    {
        $value = NumericInputValidator::validate(
            value: $value,
            mode: NumericInputMode::PERCENTAGE
        );

        return $this->calculatePercentageValues($value, function ($toPercent) {
            $this->operationAmount = $this->basePrice->multipliedBy(
                $toPercent,
                $this->roundingMode
            );

            $this->addToPriceBreakdownCollection(
                PriceOperationType::MARKUP,
                $this->operationAmount
            );
        });
    }

    /**
     * Calculates the selling price based on the specified profit margin.
     *
     * The margin is calculated as a percentage of the final selling price,
     * rather than the base price.
     *
     * @param mixed $value The desired profit margin percentage.
     * @return static
     *
     * @throws InvalidMarginException If the margin is greater than or equal to 100%.
     */
    public function margin(mixed $value): static
    {
        $value = NumericInputValidator::validate(
            value: $value,
            mode: NumericInputMode::PERCENTAGE
        );

        return $this->calculatePercentageValues($value, function ($toPercent) {
            // A margin of 100% or higher results in an invalid selling price.
            if ($toPercent >= 1) {
                throw new InvalidMarginException;
            }

            // Calculate the selling price required to achieve the desired margin.
            $sellingPrice = $this->basePrice->dividedBy(
                BigDecimal::one()->minus($toPercent),
                $this->roundingMode
            );

            // The margin amount is the difference between the selling price and base price.
            $this->operationAmount = $sellingPrice->minus($this->basePrice);

            $this->addToPriceBreakdownCollection(
                PriceOperationType::MARGIN,
                $this->operationAmount
            );
        });
    }
}