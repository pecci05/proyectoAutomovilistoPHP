<?php
namespace Dwes\AlquilerMovilidad;

require_once "Util/CupoSuperadoException.php";
require_once "Util/VehiculoYaAlquiladoException.php";

use Dwes\AlquilerMovilidad\Util\CupoSuperadoException;
use Dwes\AlquilerMovilidad\Util\VehiculoYaAlquiladoException;


class Cliente
{
    private int $numVehiculosAlquilados = 0;
    private array $vehiculosAlquilados = [];

    public function __construct(
        private string $user,
        private string $password,
        private int    $maxAlquilerConcurrente = 3
    )
    {
    }

    public function getVehiculosAlquilados(): array
    {
        return $this->vehiculosAlquilados;
    }

    public function setVehiculosAlquilados(array $vehiculosAlquilados): void
    {
        $this->vehiculosAlquilados = $vehiculosAlquilados;
    }

    public function getUser(): string
    {
        return $this->user;
    }

    public function setUser(string $user): void
    {
        $this->user = $user;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getMaxAlquilerConcurrente(): int
    {
        return $this->maxAlquilerConcurrente;
    }

    public function setMaxAlquilerConcurrente(int $maxAlquilerConcurrente): void
    {
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
    }



    function getNumVehiculosAlquilados()
    {
        return $this->numVehiculosAlquilados;
    }

    function muestraResumen()
    {
        echo $this->user . "<br>";
        foreach ($this->vehiculosAlquilados as $vehiculo){
            echo $vehiculo->muestraResumen(). "<br>";
        }
        echo "<br>";
    }

    function tieneAlquilado(Vehiculo $v): bool
    {
        return in_array($v, $this->vehiculosAlquilados,true);
    }

    public function alquilar(Vehiculo $v): bool
    {
        if (count($this->vehiculosAlquilados) == $this->maxAlquilerConcurrente){
            throw new CupoSuperadoException();
            return false;
        }

        if (in_array($v, $this->vehiculosAlquilados,true)){
            throw new VehiculoYaAlquiladoException();
            return false;
        }

            $this->numVehiculosAlquilados++;
            echo "<p> Se ha sumado 1 a vehiculos alquilados</p>";
            $this->vehiculosAlquilados[] = $v;
            echo "<p> Se ha añadido el vehiculo al array</p>";
            $v->alquilado = true;
            return true;

    }

    public function devolver(int $numVehiculo): ?Vehiculo
    {
        $vehiculo = array_filter($this->vehiculosAlquilados, fn(Vehiculo $v) => $v->getNumero() == $numVehiculo);
        $position = array_search($this->vehiculosAlquilados, $vehiculo);

        if (in_array($vehiculo, $this->vehiculosAlquilados,true)) {
            array_splice($this->vehiculosAlquilados, $position, 1);
            $this->numVehiculosAlquilados--;
            $vehiculo->alquilado = false;
            return $vehiculo;
        } else {
            return null;
        }
    }

    function listaAlquileres(): void
    {
        var_dump($this->vehiculosAlquilados);
    }
}