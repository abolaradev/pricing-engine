<?php

namespace Abolaradev\Price\Exceptions;

use InvalidArgumentException;

/**
 * Exception thrown when the requested currency is not registered.
 */
class CurrencyNotFoundException extends InvalidArgumentException
{
    /**
     * Create a new CurrencyNotFoundException instance.
     *
     * @param string $currencyCode The unregistered currency code.
     */
    public function __construct(string $currencyCode)
    {
        parent::__construct(
            sprintf('The currency [%s] has not been registered.', $currencyCode)
        );
    }
}