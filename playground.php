<?php

use LeoNickl\Regression\OLS;

require __DIR__.'/vendor/autoload.php';

$y = vector([10, 16, 19, 27, 30, 40]);
$X = matrix([
    [1, 1, 5],
    [1, 2, 1],
    [1, 3, 9],
    [1, 4, 10],
    [1, 7, 20],
    [1, 8, 27],
])->columns(['const', 'x', 'z']);

$reg = new OLS($y, $X);

echo "\n", $reg->summary(), "\n";
