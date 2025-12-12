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

    public function beta(): Vector
    {
        return $this->X->transpose()->times($this->X)->invert()
            ->times($this->X->transpose())->times($this->y)
            ->vector();
    }

    public function predict(Matrix $X): Vector
    {
        return $X->times($this->beta())->vector();
    }

    public function fitted(): Vector
    {
        return $this->predict($this->X);
    }
}
