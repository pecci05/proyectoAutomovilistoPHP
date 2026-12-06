<?php

namespace Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad;

use Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Util\LogFactory;
use Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Util\ClienteNoEncontradoException;
use Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Util\VehiculoNoEncontradoException;


class AlquilerMovilidad
{
    private Logger $logger;


    public function __construct(
        private string $direccion,
        private array  $vehiculos = [],
        private array  $socios = [],
        private int    $numVehiculosAlquilados = 0,
        private int    $numTotalAlquileres = 0
    )
    {
        $this->logger = LogFactory::crearLogFactory();
    }

    private function incluirVehiculo(Vehiculo $vehiculo)
    {
        $this->vehiculos[] = $vehiculo;
    }

    function incluirCocheElectrico(string $titulo, float $precio, string $marcaModelo, int $plazasMin, int $plazasMax)
    {
        $this->incluirVehiculo(new CocheElectrico($titulo, count($this->vehiculos), $precio, $marcaModelo, $plazasMin, $plazasMax));
    }

    function incluirBicicletaElectrica(string $titulo, float $precio, int $marchas, string $tipo)
    {
        $this->incluirVehiculo(new BicicletaElectrica($titulo, count($this->vehiculos), $precio, $marchas, $tipo));
    }

    function incluirPatinete(string $titulo, float $precio, int $autonomiaKm, int $velocidadMax = 0)
    {
        $this->incluirVehiculo(new Patinete($titulo, count($this->vehiculos), $precio, $autonomiaKm, $velocidadMax));
    }

    function listarVehiculos()
    {
        foreach ($this->vehiculos as $vehiculo) {
            echo $vehiculo->muestraResumen() . "<br>";
        }
    }

    function incluirCliente(string $nombre, int $numMax = 3)
    {
        $this->socios[] = new Cliente($nombre, count($this->socios), $numMax);
    }

    function alquilarClienteVehiculo(int $numCliente, int $numVehiculo)
    {
        $vehiculo = array_values(array_filter($this->vehiculos, fn(Vehiculo $v) => $v->getNumero() == $numVehiculo));
        $cliente = array_values(array_filter($this->socios, fn(Cliente $c) => $c->getNumero() == $numCliente));


        if (count($vehiculo) == 0) {
            $this->logger->warning("No se ha encontrado el vehículo");
            throw new VehiculoNoEncontradoException();
        }

        if (count($cliente) == 0) {
            $this->logger->warning("No se ha encontrado el cliente");
            throw new ClienteNoEncontradoException();
        }

        try {
            $cliente[0]->alquilar($vehiculo[0]);
            $this->numVehiculosAlquilados++;
            $this->numTotalAlquileres++;

        } catch (\Exception $e) {
            echo $e;
        }


        return $this;

    }

    function listarClientes()
    {
        foreach ($this->socios as $socio) {
            echo $socio->muestraResumen();
        }
    }

    function alquilarClienteVehiculos(int $numCliente, array $numerosVehiculos){
        $cliente = array_values(array_filter($this->socios, fn(Cliente $c) => $c->getNumero() == $numCliente));
        if (count($cliente) == 0){
            $this->logger->warning("No se ha encontrado el cliente", $numCliente);
            throw new ClienteNoEncontradoException();
        }

        foreach ($numerosVehiculos as $num){
            $vehiculo = array_values(array_filter($this->vehiculos, fn(Vehiculo $v) => $v->getNumero() == $num && !$v->alquilado));

            if (count($vehiculo) == 0){
                $this->logger->warning("No se ha encontrado el vehículo", $numerosVehiculos);
                throw new VehiculoNoEncontradoException();
            }
        }
    }

    function devolverClienteVehiculo(int $numCliente, int $numeroVehiculo)
    {
        $cliente = array_values(array_filter($this->socios, fn(Cliente $c) => $c->getNumero() == $numCliente));


        if (count($cliente) == 0){
            $this->logger->warning("No se ha encontrado el cliente", $numCliente);
            throw new ClienteNoEncontradoException();
        }

        return $cliente[0]->devolver($numeroVehiculo);
    }

    function devolverClienteVehiculos(int $numCliente, array $numerosVehiculos)
    {
        $array = [];
        $cliente = array_values(array_filter($this->socios, fn(Cliente $c) => $c->getNumero() == $numCliente));


        if (count($cliente) == 0){
            $this->logger->warning("No se ha encontrado el cliente", $numCliente);
            throw new ClienteNoEncontradoException();
        }

        foreach ($numerosVehiculos as $num){
            $array[] = $cliente[0]->devolver($num);
        }
        return $array;
    }
}


?>