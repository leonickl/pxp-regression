<?php

use PXP\Matrix\Vector;
use PXP\Matrix\Matrix;
use PXP\Regression\Regression;

require __DIR__.'/vendor/autoload.php';

$y = new Vector([10, 16, 19, 27]);
$X = new Matrix([
    [1, 1, 5],
    [1, 2, 1],
    [1, 3, 9],
    [1, 4, 10],
]);

echo new Regression($y, $X)->beta()->round(4), "\n",
    new Regression($y, $X)->fitted()->round(4);
