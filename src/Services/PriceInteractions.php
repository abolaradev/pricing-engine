<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Enums\PriceOperationDirection;
use Brick\Math\BigDecimal;
use Brick\Money\Money;

class PriceInteractions
{
    /**
     * Create a new PriceInteractions instance.
     *
     * @param Money $amount The initial price amount.
     *
     * @return void
     */
    public function __construct(private Money $amount)
    {}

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
    protected function applyAdjustment(mixed $value,PriceOperationDirection $operation): static
    {
        $value = NumericInputValidator::validate(
            value: $value,
            withPercentageRule: true
        );

        if(str_ends_with($value, '%')){
           $value = $this->toPercent($value);
           $rounding_mode = config('price.rounding_mode');
           $value = $this->amount->multipliedBy($value,$rounding_mode);
        }

        $this->amount = match($operation) {
            PriceOperationDirection::INCREASE => $this->amount->plus($value),
            PriceOperationDirection::DECREASE => $this->amount->minus($value)
        };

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
     * Get the calculated price amount.
     *
     * @return Money
     */
    public function calculate(): string
    {
        return (string) $this->amount;
    }
}