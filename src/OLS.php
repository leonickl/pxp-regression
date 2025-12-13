<?php

namespace PXP\Regression;

use PXP\Matrix\Matrix;
use PXP\Matrix\Vector;
use Exception;

readonly class OLS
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
        return $this->fitted()->variation();
    }

    public function SST(): float
    {
        return $this->y->variation();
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

    public function n(): int
    {
        return $this->y->length();
    }

    public function p(): int
    {
        return $this->X->width();
    }

    public function df(): int
    {
        return $this->n() - $this->p();
    }

    public function sigma2(): float
    {
        return $this->SSR() / $this->df();
    }

    public function sigma(): float
    {
        return $this->sigma2() ** .5;
    }

    public function betaVarCov(): Matrix
    {
        return $this->X->transpose()->times($this->X)->invert()
            ->scalar($this->sigma2());
    }

    public function betaVar(): Vector
    {
        return $this->betaVarCov()->diag();
    }

    public function betaStdErr(): Vector
    {
        return $this->betaVar()->map(fn($var) => $var ** .5)->vector();
    }

    public function summary(): string
    {
        $table = [];

        for($j = 0; $j < $this->p(); $j++) {
            // $table[] = ["x_j", $beta->get($j, 0), $stderr->get($j, 0)];
        }

        $summary = "Regression:\n\n";

        $beta = $this->beta();
        $stderr = $this->betaStdErr();


        return $summary;
    }
}
