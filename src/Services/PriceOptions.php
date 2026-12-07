<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Contracts\HasPrice;
use Abolaradev\Price\Enums\Currency;
use Abolaradev\Price\Traits\ConvertsToMoney;
use Brick\Math\RoundingMode;
use Brick\Money\Money;

/**
 *
 * Defines the configuration options and attributes of a price,
 * including its amount, currency, scale, and rounding mode.
 */
class PriceOptions implements HasPrice
{
    use ConvertsToMoney;

    /**
     * The initial price amount.
     *
     * @var mixed
     */
    private mixed $amount;

    /**
     * The currency used for the price.
     *
     * @var string|Currency
     */
    private string|Currency $currency;

    /**
     * The number of decimal places used for the price.
     *
     * @var int
     */
    private int $scale;

    /**
     * The rounding mode applied to price calculations.
     *
     * @var RoundingMode
     */
    private RoundingMode $roundingMode;

    /**
     * Create a new PriceOptions instance.
     *
     * Initializes the price options using the provided amount
     * and the default configuration values.
     *
     * @param mixed $amount The initial price amount.
     */
    public function __construct(mixed $amount)
    {
        $this->amount = $amount;
        $this->currency = config('price.currency');
        $this->scale = config('price.scale');
        $this->roundingMode = config('price.rounding_mode');
    }

    /**
     * Set the currency for the price.
     *
     * @param string|Currency $currency The currency to use.
     * @return static
     */
    public function currency(string|Currency $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * Set the decimal scale for the price.
     *
     * @param int $scale The number of decimal places.
     * @return static
     */
    public function scale(int $scale): static
    {
        $this->scale = $scale;

        return $this;
    }
           
    /**
     * Get the monetary value as a Money instance.
     *
     * Creates a Money object using the configured amount, currency,
     * decimal scale, and rounding mode.
     *
     * @return Money The monetary value.
     */
    public function getMoney(): Money 
    {
        return $this->toMoney(
            amount: $this->amount,
            currency: $this->currency,
            scale: $this->scale,
            roundingMode: $this->roundingMode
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
     * Get the formatted price.
     *
     * @return string
     */
    public function getFormattedAmount(): string 
    {
        $money = $this->getMoney();

        return $money->formatToLocale(config('price.format_to_locale'));
    }
}
