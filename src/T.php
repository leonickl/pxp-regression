<?php

namespace LeoNickl\Regression;

/**
 * Wrapper for T-Distribution
 */
class T
{
    public static function cdf(int $df, float $q): float
    {
        return new \gburtini\Distributions\T($df)->cdf($q);
    }
}
