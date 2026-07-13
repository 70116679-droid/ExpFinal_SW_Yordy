<?php

namespace App;

class Igv
{
    private int $monto;
    private float $igv;

    public function __construct(int $monto, float $igv)
    {
        if ($monto <= 0) {
            throw new \InvalidArgumentException("El monto debe ser mayor a cero");
        }

        if (abs($igv - 0.18) > 0.000001) {
            throw new \InvalidArgumentException("El IGV debe ser 0.18");
        }

        $this->monto = $monto;
        $this->igv = $igv;
    }

    public function getMonto(): int
    {
        return $this->monto;
    }

    public function getIgv(): float
    {
        return $this->igv;
    }
}