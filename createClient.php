<?php

require "../vendor/autoload.php";

session_start();


use Alejandro\ProyectoMovilidadUrbana5\Dwes\AlquilerMovilidad\Cliente;
if (isset($_POST['aceptarCreacionUsuario'])){

    $newUser = new Cliente($_POST['user'],$_POST['password']);
    array_push($_SESSION['usuarios'],$newUser);
}else{
    if (isset($_POST['enviar'])){
        $resend = Resend::client("re_5B8PXBk1_Hmxd8NdcnG9AXUb4diKaoZso");

        $resend->emails->send([
            'from' => 'Proyecto Automovilístico Tema5.1 <onboarding@resend.dev>', // No tocar este correo si no tenemos el domino verificado
            'to' => ['peccicarrilloalejandro@gmail.com'],
            'subject' => 'Confirmación crear usuario',
            'html' => '
    <form action="http://localhost:8000/createClient.php" method="post">
    <input type="hidden" name="user" value="'  . $_POST['user']  .'"  >
    <input type="hidden" name="password" value="'  . $_POST['password']  .'"  >
    <input type="submit" name="aceptarCreacionUsuario" value="Clickea aquí para crear el usuario ' . $_POST['user'] .'" >
    </form>
',
        ]);

        if (empty($_POST['user']) && empty($_POST['password'])){
            header("Location: formCreateClient.php");
            die();
        }

        exit("Revisa tu correo para crear al usuario");
    }
}



header("Location: mainAdmin.php");