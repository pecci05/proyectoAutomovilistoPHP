<?php

use Dwes\AlquilerMovilidad\Cliente;

require "./Dwes/AlquilerMovilidad/Cliente.php";


if (isset($_GET)){
    session_start();
    $user = $_GET['user'];

    $posicion = array_find_key(
        $_SESSION['usuarios'] ?? [],
        fn (Cliente $u) => $u->getUser() === $user
    );

//    $posicion = array_find_key($_SESSION['usuarios'], function ($user) {
//        return $user->getUser() == $user;
//    });

    array_splice($_SESSION['usuarios'],$posicion,1);

    header("Location: mainAdmin.php");
}

?>
<script>
    let a = "a";
</script>
