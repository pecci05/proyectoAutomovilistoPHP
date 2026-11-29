<?php

require "./Dwes/AlquilerMovilidad/Cliente.php";

if (isset($_POST['enviar'])){
    session_start();

    $userName = $_POST['usuario'] ;

    $userToUpdate = array_find($_SESSION['usuarios'], function ($user) use ( $userName) {
        return $user->getUser() == $userName;
    });




    $userToUpdate->setUser($_POST['user']);
    $userToUpdate->setPassword($_POST['password']);


    if ($_SESSION['usuarioLogeado']->getUser() == "admin"){
        header("Location: mainAdmin.php");
    }else{
        header("Location: mainCliente.php");
    }

}