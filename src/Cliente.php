<?php

namespace App;

class Cliente
{
    private int $numero;
    private int $dni;
    private int $codigo;

    public function __construct(int $numero, int $dni, int $codigo)
    {
        $this->numero = $numero;
        $this->dni = $dni;
        $this->codigo = $codigo;

        if (!($numero < 11 && $dni < 100000000 && $dni > 9999999 && $codigo < 11)) {
            throw new \InvalidArgumentException("Valores inválidos para el cliente");
        }
    }
    public function getNumero(): int
    {
        return $this->numero;
    }
    public function getDni(): int
    {
        return $this->dni;
    }
    public function getCodigo(): int
    {
        return $this->codigo;
    }
}



