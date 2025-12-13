<?php

namespace LeoNickl\Regression;

class T
{
    public static function cdf(int $df, float $q): float
    {
        return new \gburtini\Distributions\T($df)->cdf($q);
    }
}
