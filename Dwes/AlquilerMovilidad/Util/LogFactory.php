<?php
namespace Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Util;

use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;
use Psr\Log\LoggerInterface;

class LogFactory
{
    public static function crearLogFactory():LoggerInterface
    {
        $logger = new Logger("MovilidadLogger");
        $logger->pushHandler(new StreamHandler("logs/movilidad.log"), Level::Debug);
        return $logger;
    }

}
