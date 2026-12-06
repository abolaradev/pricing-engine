<?php

namespace Abolaradev\Price\Enums;

enum PriceOperationType: string
{
    case INITIAL_PRICE = 'initial_price';
    case TAX = 'tax';
    case FEE = 'fee';
    case MARKUP = 'markup';
    case MARGIN = 'margin';
    case SHIPPING_COST = 'shipping_cost';
    case DISCOUNT = 'discount';
    case FINAL_PRICE = 'final_price';
}