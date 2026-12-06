<?php
namespace Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad;



use  Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Util\CupoSuperadoException;
use Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Util\VehiculoYaAlquiladoException;
use Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Util\LogFactory;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;


class Cliente
{
    private int $numVehiculosAlquilados = 0;
    private array $vehiculosAlquilados = [];
    private Logger $logger;

    public function __construct(
        private string $user,
        private string $password,
        private int    $maxAlquilerConcurrente = 3
    )
    {
        $this->logger = LogFactory::crearLogFactory();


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
            $this->logger->warning("El cupo del cliente " . $this->user . " se ha superado, no se ha podido añadir el vehiculo " . $v->getNumero());
            throw new CupoSuperadoException();
            return false;
        }

        if (in_array($v, $this->vehiculosAlquilados,true)){
            $this->logger->warning("El cliente " . $this->user . " ha intentado alquilar de nuevo el vehiculo " . $v->getNUmero());
            throw new VehiculoYaAlquiladoException();
            return false;
        }

            $this->numVehiculosAlquilados++;
            $this->logger->info("Se ha sumado 1 a vehiculos alquilados");
            $this->vehiculosAlquilados[] = $v;
            $this->logger->info("Se ha añadido el vehiculo al array");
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