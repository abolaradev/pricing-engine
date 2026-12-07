<?php

namespace Abolaradev\Price\Contracts;

interface HasPrice
{    
    /**
     * Get the price amount.
     *
     * @return string
     */
    public function getAmount(): string;
    
    /**
     * Get the formatted price amount.
     *
     * @return string
     */
    public function getFormattedAmount(): string;
}