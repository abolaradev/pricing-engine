<?php

namespace Abolaradev\Price\Enums;

enum NumericInputMode: string
{
    case NUMERIC = 'numeric';
    case PERCENTAGE = 'percentage';
    case BOTH = 'numeric and percentage';
}