<?php
use App\Igv;
use App\Empleado;
use App\Cliente;
use PHPUnit\Framework\TestCase;

class IgvTest extends TestCase
{
    public function testCalcularIgv()
    {
        $igv = new Igv(1500, 0.18);
        $this->assertEquals(1770, $igv->getMonto() + ($igv->getMonto() * $igv->getIgv()));
    }
    public function testIgvInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $igv = new Igv(1500, 0.5);
    }
    public function testMontoInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $igv = new Igv(-1500, 0.18);
    }
    public function testIgvNegativo()
    {
        $this->expectException(InvalidArgumentException::class);
        $igv = new Igv(1500, -0.18);
    }
    public function testIgvMayorQueUno()
    {
        $this->expectException(InvalidArgumentException::class);
        $igv = new Igv(1500, 1.5);
    }
    public function testMontoCero()
    {
        $this->expectException(InvalidArgumentException::class);
        $igv = new Igv(0, 0.18);
    }

}
