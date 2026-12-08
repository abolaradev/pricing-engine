<?php

namespace Abolaradev\Price\Collections;

use Abolaradev\Price\Contracts\HasPrice;
use Abolaradev\Price\Data\PriceBreakdown;
use Abolaradev\Price\Enums\PriceOperationType;
use Illuminate\Support\Collection;

/**
 * Represents a collection of price components and their breakdown.
 *
 * Provides dedicated methods for retrieving individual price components.
 */
class PriceBreakdownCollection extends Collection implements HasPrice
{
    /**
     * Get the initial price breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getInitialPrice(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::INITIAL_PRICE->value);
    }

    /**
     * Get the tax breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getTax(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::TAX->value);
    }

    /**
     * Get the fee breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getFee(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::FEE->value);
    }

    /**
     * Get the markup breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getMarkup(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::MARKUP->value);
    }

    /**
     * Get the margin breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getMargin(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::MARGIN->value);
    }

    /**
     * Get the shipping cost breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getShippingCost(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::SHIPPING_COST->value);
    }

    /**
     * Get the shipping cost breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getDiscount(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::DISCOUNT->value);
    }

    /**
     * Get the final price breakdown.
     *
     * @return PriceBreakdown|PriceBreakdownCollection
     */
    public function getFinalPrice(): PriceBreakdown|PriceBreakdownCollection
    {
        return $this->get(PriceOperationType::FINAL_PRICE->value);
    }
    
    /**
     * Convert each price breakdown into a collection containing its price details.
     *
     * @return PriceBreakdownCollection
     */
    public function toCollection(): PriceBreakdownCollection
    {
        return $this->map(
            fn (PriceBreakdown $item) => PriceBreakdownCollection::make([
                'amount' => $item->amount,
                'currency' => $item->currency,
                'formattedAmount' => $item->formattedAmount,
                'scale' => $item->scale,
            ])
        );
    }

    /**
     * Get the formatted amount.
     * 
     * @return string
     */
    public function getFormattedAmount(): string
    {
        return $this->get('formattedAmount');
    }

    /**
     * Get the price amount.
     * 
     * @return string
     */
    public function getAmount(): string
    {
        return $this->get('amount');
    }

    /**
     * Get the price scale.
     * 
     * @return string
     */
    public function getScale(): int
    {
        return $this->get('scale');
    }

    /**
     * Get the currency code.
     * 
     * @return string
     */
    public function getCurrencyCode(): string
    {
        $currency = $this->get('currency');

        return $currency['currency_code'];
    }

    /**
     * Get the currency name.
     * 
     * @return string
     */
    public function getCurrencyName(): string
    {
        $currency = $this->get('currency');

        return $currency['currency_name'];
    }
}