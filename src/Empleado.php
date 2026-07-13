<?php

namespace App;

Class Empleado
{
    private int $sueldo;
    private float $retencion;

    public function __construct(int $sueldo, float $retencion)
    {
        if ($sueldo <= 0) {
            throw new \InvalidArgumentException("El sueldo debe ser mayor a cero");
        }

        if (abs($retencion - 0.08) > 0.000001) {
            throw new \InvalidArgumentException("La retención debe ser 0.08");
        }

        $this->sueldo = $sueldo;
        $this->retencion = $retencion;
    }

    public function getSueldo(): int
     {
        return $this->sueldo;
    }

    public function getRetencion(): float
    {
        return $this->retencion;
    }
}