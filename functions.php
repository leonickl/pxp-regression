<?php

use PXP\Matrix\Vector;

function sum(Vector $v): float
{
    return array_sum($v->col(0));
}

function length(Vector $v): int
{
    return $v->length();
}

function mean(Vector $v, int $ddof = 0): float
{
    return sum($v) / (length($v) - $ddof);
}

function variance(Vector $v, int $ddof = 0): float
{
    $mean = mean($v);
    return mean($v->map(fn($elem) => ($elem - $mean) ** 2)->vector(), $ddof);
}

function variation(Vector $v): float
{
    $mean = mean($v);
    return sum($v->map(fn($elem) => ($elem - $mean) ** 2)->vector());
}
