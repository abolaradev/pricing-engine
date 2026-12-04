<?php

namespace Abolaradev\Price\Exceptions;

use InvalidArgumentException;

/**
 * Exception thrown when a numeric input value is invalid.
 */
class InvalidNumericInputException extends InvalidArgumentException
{
    /**
     * Create a new InvalidNumericInputException instance.
     *
     * @param mixed $value The invalid input value.
     */
    public function __construct($value)
    {
        $message = sprintf('The given value [%s] is not a valid numeric input.', $value);

        parent::__construct($message);
    }
}