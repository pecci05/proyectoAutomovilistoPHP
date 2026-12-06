<?php
namespace Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad;


use Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Resumible as Resumible;

abstract class Vehiculo implements Resumible

{

    const float IVA = 0.21;

    public function __construct(
        public string $titulo,
        private int   $numero,
        private float $precio,
        public bool $alquilado = false
    )
    {
    }

    public function getNumero():int
    {
        return $this->numero;
    }

    public function getPrecio():float
    {
        return $this->precio;
    }

    public function getPrecioConIVA():float
    {
        return ($this->precio + ($this->precio*self::IVA));
    }

    public function muestraResumen():void
    {
        echo "<br>";
        echo "Titulo: " . $this->titulo . "<br>";
        echo "Numero: " . $this->numero . "<br>";
        echo "Precio: " .$this->precio . "<br>";
    }


}

?>