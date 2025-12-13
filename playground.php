<?php

use PXP\Regression\OLS;

require __DIR__.'/vendor/autoload.php';

$y = vector([10, 16, 19, 27, 30, 40]);
$X = matrix([
    [1, 1, 5],
    [1, 2, 1],
    [1, 3, 9],
    [1, 4, 10],
    [1, 7, 20],
    [1, 8, 27],
]);

$reg = new OLS($y, $X);

echo $X, "\n", $reg->beta()->round(4), "\n",
    // $reg->fitted()->round(4), "\n",
    // $reg->resid()->round(4), "\n",
    // $reg->SSR(), "\n",
    // $reg->SSE(), "\n",
    // $reg->SST(), "\n",
    // $reg->R2(), "\n",
    $reg->R2adj(), "\n",
    $reg->sigma(), "\n\n",
    $reg->betaStdErr()->round(4), "\n\n",
    $reg->summary(), "\n";
