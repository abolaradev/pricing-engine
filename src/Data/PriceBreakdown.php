<?php

namespace Abolaradev\Price\Data;

use Brick\Money\Money;

/**
 * Represents a breakdown of a price with its monetary and formatting details.
 *
 * This class provides an immutable snapshot of a Money instance,
 * including its raw amount, currency information, formatted amount, and scale.
 */
readonly class PriceBreakdown
{
    /**
     * The original Money instance.
     */
    public readonly Money $money;

    /**
     * The raw monetary amount as a string.
     */
    public readonly string $amount;

    /**
     * The currency information, including its name and code.
     *
     * @var array{
     *     currency_name: string,
     *     currency_code: string
     * }
     */
    public readonly array $currency;

    /**
     * The formatted monetary amount based on the configured locale.
     */
    public readonly string $formattedAmount;

    /**
     * The decimal scale of the monetary amount.
     */
    public readonly int $scale;

    /**
     * Create a new price breakdown instance.
     *
     * Extracts monetary details and formatting information
     * from the provided Money instance.
     *
     * @param Money $money The monetary value to represent.
     */
    public function __construct(Money $money)
    {
        $this->money = $money;
        $this->amount = $money->getAmount()->toString();
        $this->currency = [
            'currency_name' => $money->getCurrency()->getName(),
            'currency_code' => $money->getCurrency()->getCurrencyCode(),
        ];
        $this->formattedAmount = $money->formatToLocale(config('price.format_to_locale'));
        $this->scale = $money->getAmount()->getScale();
    }
}