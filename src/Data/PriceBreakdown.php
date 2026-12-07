<?php

namespace Abolaradev\Price\Data;

use Abolaradev\Price\Contracts\HasPrice;
use Brick\Money\Money;

/**
 * Represents an immutable breakdown of a monetary value.
 *
 * Stores the original Money instance along with its amount,
 * currency information, formatted representation, and decimal scale.
 */
readonly class PriceBreakdown implements HasPrice
{
    /**
     * Create a new price breakdown instance.
     *
     * @param Money $money The original monetary value.
     * @param string $amount The raw monetary amount as a decimal string.
     * @param array $currency The currency name and code.
     * @param string $formattedAmount The locale-formatted monetary amount.
     * @param int $scale The number of decimal places in the amount.
     */
    public function __construct(
        public Money $money,
        public string $amount,
        public array $currency,
        public string $formattedAmount,
        public int $scale
    ) {}

    /**
     * Create a price breakdown from a Money instance.
     *
     * Extracts the monetary details and formats the amount
     * using the locale configured in the price settings.
     *
     * @param Money $money The monetary value to convert.
     * @return static
     */
    public static function fromObject(Money $money): static
    {
        return new self(
            money: $money,
            amount: $money->getAmount()->toString(),
            currency: [
                'currency_name' => $money->getCurrency()->getName(),
                'currency_code' => $money->getCurrency()->getCurrencyCode(),
            ],
            formattedAmount: $money->formatToLocale(config('price.format_to_locale')),
            scale: $money->getAmount()->getScale()
        );
    }
    
    /**
     * Get the price amount.
     *
     * @return string
     */
    public function getAmount(): string
    {
        return $this->amount;
    }

    /**
     * Get the formatted price amount.
     *
     * @return string The formatted price.
     */
    public function getFormattedAmount(): string
    {
        return $this->formattedAmount;
    }
}
