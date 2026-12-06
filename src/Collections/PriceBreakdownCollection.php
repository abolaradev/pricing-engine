<?php

namespace Abolaradev\Price\Collections;

use Abolaradev\Price\Data\PriceBreakdown;
use Abolaradev\Price\Enums\PriceOperationType;
use Illuminate\Support\Collection;

/**
 * Represents a collection of price components and their breakdown.
 *
 * Provides dedicated methods for retrieving individual price components.
 */
class PriceBreakdownCollection extends Collection
{
    /**
     * Get the initial price breakdown.
     *
     * @return PriceBreakdown
     */
    public function getInitialPrice(): PriceBreakdown
    {
        return $this->get(PriceOperationType::INITIAL_PRICE->value);
    }

    /**
     * Get the tax breakdown.
     *
     * @return PriceBreakdown
     */
    public function getTax(): PriceBreakdown
    {
        return $this->get(PriceOperationType::TAX->value);
    }

    /**
     * Get the fee breakdown.
     *
     * @return PriceBreakdown
     */
    public function getFee(): PriceBreakdown
    {
        return $this->get(PriceOperationType::FEE->value);
    }

    /**
     * Get the markup breakdown.
     *
     * @return PriceBreakdown
     */
    public function getMarkup(): PriceBreakdown
    {
        return $this->get(PriceOperationType::MARKUP->value);
    }

    /**
     * Get the margin breakdown.
     *
     * @return PriceBreakdown
     */
    public function getMargin(): PriceBreakdown
    {
        return $this->get(PriceOperationType::MARGIN->value);
    }

    /**
     * Get the shipping cost breakdown.
     *
     * @return PriceBreakdown
     */
    public function getShippingCost(): PriceBreakdown
    {
        return $this->get(PriceOperationType::SHIPPING_COST->value);
    }

    /**
     * Get the final price breakdown.
     *
     * @return PriceBreakdown
     */
    public function getFinalPrice(): PriceBreakdown
    {
        return $this->get(PriceOperationType::FINAL_PRICE->value);
    }
}