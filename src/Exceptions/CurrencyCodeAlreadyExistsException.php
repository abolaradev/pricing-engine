<?php

namespace Abolaradev\Price\Exceptions;

use InvalidArgumentException;

/**
 * Exception thrown when a currency code is already defined.
 */
class CurrencyCodeAlreadyExistsException extends InvalidArgumentException
{
    /**
     * Create a new CurrencyCodeAlreadyExistsException instance.
     *
     * @param string $currencyCode The currency code that already exists.
     */
    public function __construct(string $currencyCode)
    {
        parent::__construct(
            sprintf(
                'The currency code [%s] is already defined. Please use a different currency code.',
                $currencyCode
            )
        );
    }
}