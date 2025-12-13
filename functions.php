<?php

use LeoNickl\Regression\Regression;

function regress(array $y, string $name = 'y')
{
    return new Regression($y, $name);
}
