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

    public function resid(): Vector
    {
        return $this->y->minus($this->fitted())->vector();
    }

    public function SSR(): float
    {
        $resid = $this->resid();
        return $resid->inner($resid)->get(0, 0);
    }

    public function SSE(): float
    {
        return variation($this->fitted());
    }

    public function SST(): float
    {
        return variation($this->y);
    }

    public function R2(): float
    {
        return $this->SSE() / $this->SST();
    }

    public function R2adj(): float
    {
        return 1 - $this->SSR() / $this->SST()
            * ($this->y->length() - 1)
            / ($this->y->length() - $this->X->width());
    }
}
