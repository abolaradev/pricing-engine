<?php

namespace Abolaradev\Price\Enums;

enum PriceOperationDirection: string
{
    case INCREASE = 'increase';
    case DECREASE = 'decrease';
}