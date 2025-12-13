<?php

namespace LeoNickl\Regression;

use LeoNickl\Matrix\Matrix;
use LeoNickl\Matrix\Vector;
use LeoNickl\Regression\T;
use Exception;

/**
 * Ordinary Least Squares Estimation
 */
class OLS
{
    private const CACHEABLE = [
        'beta', 'fitted', 'resid', 'SSR', 'SSE', 'SST',
        'R2', 'R2adj', 'n', 'p', 'df', 'sigma2', 'sigma',
        'betaVarCov', 'betaVar', 'betaStdErr',
        'tValues', 'pValues',
    ];

    private array $cache;

    public function __construct(private readonly Vector $y, private readonly Matrix $X) {
        if($y->length() !== $X->height()) {
            throw new Exception('Regressand must be as long as regressor matrix');
        }

        $this->cache = [];
    }

    private function beta(): Vector
    {
        return $this->X->transpose()->times($this->X)->invert()
            ->times($this->X->transpose())->times($this->y)
            ->vector();
    }

    public function predict(Matrix $X): Vector
    {
        return $X->times($this->beta)->vector();
    }

    private function fitted(): Vector
    {
        return $this->predict($this->X);
    }

    private function resid(): Vector
    {
        return $this->y->minus($this->fitted)->vector();
    }

    private function SSR(): float
    {
        return $this->resid->inner($this->resid)->get(0, 0);
    }

    private function SSE(): float
    {
        return $this->fitted->variation();
    }

    private function SST(): float
    {
        return $this->y->variation();
    }

    private function R2(): float
    {
        return $this->SSE / $this->SST;
    }

    private function R2adj(): float
    {
        return 1 - $this->SSR / $this->SST
            * ($this->n - 1) / $this->df;
    }

    private function n(): int
    {
        return $this->y->length();
    }

    private function p(): int
    {
        return $this->X->width();
    }

    private function df(): int
    {
        return $this->n - $this->p;
    }

    private function sigma2(): float
    {
        return $this->SSR / $this->df;
    }

    private function sigma(): float
    {
        return $this->sigma2 ** .5;
    }

    private function betaVarCov(): Matrix
    {
        return $this->X->transpose()->times($this->X)->invert()
            ->scalar($this->sigma2);
    }

    private function betaVar(): Vector
    {
        return $this->betaVarCov->diag();
    }

    private function betaStdErr(): Vector
    {
        return $this->betaVar->map(fn($var) => $var ** .5)->vector();
    }

    private function tValues(): Vector
    {
        $tValues = [];

        for($j = 0; $j < $this->p; $j++) {
            $tValues[] = $this->beta->get($j, 0) / $this->betaStdErr->get($j, 0);
        }

        return vector($tValues);
    }

    private function pValues(): Vector
    {
        return $this->tValues->map(fn($t) => (1 - T::cdf($this->df, abs($t))) * 2)->vector();
    }

    public function summary(): string
    {
        $table = [];

        for($j = 0; $j < $this->p; $j++) {
            $table[] = [
                $this->beta->get($j, 0),
                $this->betaStdErr->get($j, 0),
                $this->tValues->get($j, 0),
                $this->pValues->get($j, 0),
            ];
        }

        return "\n".matrix($table)
            ->round(4)
            ->columns(['estimate', 'std. error', 't-value', 'p-value'])
            ->index($this->X->columns())."\n";
    }

    public function __get(string $name)
    {
        if(! in_array($name, self::CACHEABLE)) {
            throw new Exception("attribute '$name' is not cacheable");
        }

        if(! array_key_exists($name, $this->cache)) {
            $this->cache[$name] = $this->$name();
        }

        return $this->cache[$name];
    }

    public function __toString(): string
    {
        return $this->summary();
    }
}
