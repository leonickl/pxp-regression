<?php

namespace LeoNickl\Regression;

use LeoNickl\Regression\OLS;

class Regression
{
    private array $regressors = [];
    private bool $constant = true;

    public function __construct(private array $y, private string $yName) {}

    public function on(array $x, ?string $name = null): Regression
    {
        if(count($this->y) !== count($x)) {
            throw new Exception('Regressor must have same length as regressand');
        }

        $this->regressors[$name ?? 'x'.count($this->regressors)] = $x;
        return $this;
    }

    public function constant(bool $constant): Regression
    {
        $this->constant = $constant;
        return $this;
    }

    public function ols(): OLS
    {
        if($this->constant) {
            $this->regressors = ['const' => array_fill(0, count($this->y), 1), ...$this->regressors];
        }

        $y = vector($this->y)->columns([$this->yName]);

        $X = matrix(array_values($this->regressors))
            ->t()
            ->columns(array_keys($this->regressors));

        return new OLS($y, $X);
    }
}
