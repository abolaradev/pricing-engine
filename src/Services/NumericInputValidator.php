<?php

namespace Abolaradev\Price\Services;

use Abolaradev\Price\Enums\NumericInputMode;
use Abolaradev\Price\Exceptions\InvalidNumericInputException;

/**
 * Validates numeric and percentage input values.
 */
class NumericInputValidator
{
    /**
     * Validate an input value based on the specified validation mode.
     *
     * @param int|string $value The value to validate.
     * @param NumericInputMode $mode The allowed input format.
     *
     * @throws InvalidNumericInputException If the input does not match the specified mode.
     *
     * @return int|string
     */
    public static function validate(
        int|string $value,NumericInputMode $mode = NumericInputMode::NUMERIC
    ): int|string {
        $numeric = preg_match('/^-?\d+(?:\.\d+)?$/', (string) $value) === 1;

        $percentage = preg_match('/^-?\d+(?:\.\d+)?%$/', (string) $value) === 1;

        $isValid = match ($mode) {
            NumericInputMode::NUMERIC => $numeric,
            NumericInputMode::PERCENTAGE => $percentage,
            NumericInputMode::BOTH => $numeric || $percentage,
        };

        if (! $isValid) {
            throw new InvalidNumericInputException($value,$mode->value);
        }

        return $value;
    }
}