<?php
use App\Empleado;
use PHPUnit\Framework\TestCase;

class EmpleadoTest extends TestCase
{
    public function testCrearEmpleado()
    {
        $empleado = new Empleado(2000, 0.08);
        $this->assertEquals(1840, $empleado->getSueldo() - ($empleado->getSueldo() * $empleado->getRetencion()));
    }
    public function testRetencionInvalida()
    {
        $this->expectException(InvalidArgumentException::class);
        $empleado = new Empleado(2000, 1.5);
    }
    public function testSueldoInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $empleado = new Empleado(-2000, 0.08);
    }
    public function testRetencionNegativa()
    {
        $this->expectException(InvalidArgumentException::class);
        $empleado = new Empleado(2000, -0.08);
    }
    public function testRetencionMayorQueUno()
    {
        $this->expectException(InvalidArgumentException::class);
        $empleado = new Empleado(2000, 1.5);
    }
    public function testSueldoCero()
    {
        $this->expectException(InvalidArgumentException::class);
        $empleado = new Empleado(0, 0.08);
    }
}

