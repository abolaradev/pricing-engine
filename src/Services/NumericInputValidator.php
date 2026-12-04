<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Exceptions\InvalidNumericInputException;

/**
 * Validate numeric input values.
 */
class NumericInputValidator
{
    /**
     * Validate a numeric value with optional percentage support.
     *
     * @param int|string $value The value to validate.
     * @param bool $withPercentageRule Whether percentage values are allowed.
     *
     * @throws \Abolaradev\Price\Exceptions\InvalidNumericInputException If the given value is not a valid numeric or percentage input.
     *
     * @return int|string
     */
    public static function validate(int|string $value, bool $withPercentageRule = false): int|string
    {
        $numeric = preg_match('/^-?\d+(?:\.\d+)?$/', $value) === 1;
        $percentage = $withPercentageRule && preg_match('/^-?\d+(?:\.\d+)?%$/', $value) === 1;

        if (! $numeric && ! $percentage) {
            throw new InvalidNumericInputException($value);
        }

        return $value;
    }
}