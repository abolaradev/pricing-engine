<?php

namespace Abolaradev\Price\Exceptions;

use InvalidArgumentException;

/**
 * Exception thrown when an input value does not match the allowed numeric input mode.
 */
class InvalidNumericInputException extends InvalidArgumentException
{
    /**
     * Create a new InvalidNumericInputException instance.
     *
     * @param string $value The invalid input value.
     * @param string $allowedMode The expected input mode.
     */
    public function __construct(string $value, string $allowedMode)
    {
        $message = sprintf(
            'The given value [%s] is invalid. Allowed input mode: [%s].',
            $value,
            $allowedMode
        );

        parent::__construct($message);
    }
}