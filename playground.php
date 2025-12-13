<?php

use LeoNickl\Regression\OLS;

require __DIR__.'/vendor/autoload.php';

$y = [10, 16, 19, 27, 30, 40];
$x = [1, 2, 3, 4, 7, 8];
$z = [5,1,9,10,20,27];

echo regress($y)->on($x, 'x')->on($z, 'z')->ols();
