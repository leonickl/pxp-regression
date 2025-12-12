<?php

namespace PXP\Regression;

use PXP\Matrix\Matrix;
use PXP\Matrix\Vector;
use Exception;

readonly class Regression
{
    public function __construct(private Vector $y, private Matrix $X) {
        if($y->length() !== $X->height()) {
            throw new Exception('Regressand must be as long as regressor matrix');
        }
    }

    public function beta(): Matrix
    {
        return $this->X->transpose()->times($this->X)->invert()
            ->times($this->X->transpose())->times($this->y);
    }

    public function predict(Matrix $X): Matrix
    {
        return $X->times($this->beta());
    }

    public function fitted(): Matrix
    {
        return $this->predict($this->X);
    }
}
