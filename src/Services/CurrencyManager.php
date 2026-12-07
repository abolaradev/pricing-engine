<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Enums\Currency as EnumsCurrency;
use Abolaradev\Price\Exceptions\CurrencyCodeAlreadyExistsException;
use Abolaradev\Price\Exceptions\CurrencyNotFoundException;
use Brick\Money\Currency;
use Brick\Money\CurrencyType;

/**
 * Manages custom currencies used by the price package.
 */
class CurrencyManager
{
    /**
     * The registered custom currencies.
     *
     * @var array<string, Currency>
     */
    private static array $currencies = [];

    /**
     * Register a new custom currency.
     *
     * @param string $currencyCode The currency code.
     * @param string $currencyName The currency name.
     * @param int $defaultFractionDigits The default number of fraction digits.
     *
     * @throws CurrencyCodeAlreadyExistsException
     */
    public static function register(
        string $currencyCode,
        string $currencyName,
        int $defaultFractionDigits = 2
    ): void {

        if (EnumsCurrency::tryFrom($currencyCode) !== null || array_key_exists($currencyCode,self::$currencies)) {
            throw new CurrencyCodeAlreadyExistsException($currencyCode);
        }

        $currency = new Currency(
            currencyCode: $currencyCode,
            numericCode: null,
            name: $currencyName,
            defaultFractionDigits: $defaultFractionDigits,
            currencyType: CurrencyType::Custom
        );

        self::$currencies[$currencyCode] = $currency;
    }

    /**
     * Determine whether a custom currency is registered.
     *
     * @param string $currencyCode The currency code to check.
     *
     * @return bool
     */
    public static function has(string $currencyCode): bool
    {
        return array_key_exists($currencyCode, self::$currencies);
    }

    /**
     * Retrieve a registered custom currency.
     *
     * @param string $currencyCode The currency code to retrieve.
     *
     * @return Currency
     *
     * @throws CurrencyNotFoundException
     */
    public static function use(string $currencyCode): Currency
    {
        if (self::has($currencyCode) == false) {
            throw new CurrencyNotFoundException($currencyCode);
        }

        return self::$currencies[$currencyCode];
    }
}