<?php

require "./Dwes/AlquilerMovilidad/Cliente.php";

use Dwes\AlquilerMovilidad\Cliente;

if (isset($_POST['enviar'])){
    if (empty($_POST['user']) && empty($_POST['password'])){
        header("Location: formCreateClient.php");
        die();
    }
    session_start();
    $newUser = new Cliente($_POST['user'],$_POST['password']);
    array_push($_SESSION['usuarios'],$newUser);
}

header("Location: mainAdmin.php");