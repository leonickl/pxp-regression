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

$reg = new Regression($y, $X);

echo $reg->beta()->round(4), "\n",
    $reg->fitted()->round(4), "\n",
    $reg->resid()->round(4), "\n",
    $reg->SSR(), "\n",
    $reg->SSE(), "\n",
    $reg->SST(), "\n",
    $reg->R2(), "\n",
    $reg->R2adj();
