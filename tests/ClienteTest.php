<?php
use App\Cliente;
use PHPUnit\Framework\TestCase;

class ClienteTest extends TestCase
{
    public function testRuc()
    {
        $cliente = new Cliente(10, 70116679, 1);
        $this->assertEquals(10701166791, $cliente->getNumero() . $cliente->getDni() . $cliente->getCodigo());
    }
    public function testRucInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $cliente = new Cliente(12, 70116679, 1);
    }
    public function testDniInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $cliente = new Cliente(10, 100000000, 1);
    }
    public function testCodigoInvalido()
    {
        $this->expectException(InvalidArgumentException::class);
        $cliente = new Cliente(10, 70116679, 12);
    }
    public function testDniMenorA8Digitos()
    {
        $this->expectException(InvalidArgumentException::class);
        $cliente = new Cliente(10, 999999, 1);
    }
    public function testDniMayorA8Digitos()
    {
        $this->expectException(InvalidArgumentException::class);
        $cliente = new Cliente(10, 100000000, 1);
    }
}
