<?php

namespace Abolaradev\Price\Exceptions;

use InvalidArgumentException;

/**
 * Exception thrown when the specified profit margin is invalid.
 */
class InvalidMarginException extends InvalidArgumentException
{
    /**
     * Create a new InvalidMarginException instance.
     */
    public function __construct()
    {
        parent::__construct(
            message: 'The specified margin must be less than 100%.'
        );
    }
}