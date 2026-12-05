<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Enums\Currency;
use Brick\Math\RoundingMode;

/**
 *
 * Defines the configuration options and attributes of a price,
 * including its amount, currency, scale, and rounding mode.
 */
class PriceOptions
{
    /**
     * The initial price amount.
     *
     * @var mixed
     */
    private mixed $amount;

    /**
     * The currency used for the price.
     *
     * @var Currency
     */
    private Currency $currency;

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
     * @param Currency $currency The currency to use.
     * @return static
     */
    public function currency(Currency $currency): static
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
     * Set the rounding mode for price calculations.
     *
     * @param RoundingMode $roundingMode The rounding mode to use.
     * @return static
     */
    public function roundingMode(RoundingMode $roundingMode): static
    {
        $this->roundingMode = $roundingMode;

        return $this;
    }

    /**
     * Convert the price options into an associative array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
