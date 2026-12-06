<?php

require "../vendor/autoload.php";


use  Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Cliente;

session_start();

$usuarios = [];

if (isset($_SESSION['usuarios'])){
    $usuarios = $_SESSION['usuarios'];
}else{
    $usuarios[] = new Cliente("admin", "admin");
    $usuarios[] = new Cliente("user", "user");
    $_SESSION['usuarios'] = $usuarios;
}

if (isset($_POST['user'])){
    $user = $_POST['user'];
    $password = $_POST['password'];


//    var_dump($_SESSION);

    foreach ($usuarios as $usuario){
        if ($usuario->getUser() == $user && $usuario->getPassword() == $password) {
            $_SESSION['usuarioLogeado'] = $usuario;

            if ($user == "admin"){
                header("Location: mainAdmin.php");
                die();
            }else{
                header("Location: mainCliente.php");
                die();
            }
        }
    }


}

    header("Location: index.php");
