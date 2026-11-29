<?php
require "./Dwes/AlquilerMovilidad/Cliente.php";


if (isset($_GET['user'])) {
    session_start();
    $userName = $_GET['user'];

    $userToUpdate = array_find($_SESSION['usuarios'], function ($user) use ($userName) {
        return $user->getUser() == $userName;
    });

}


?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>
<body>
<h1>Crear usuario</h1>
<form method="post" action="updateClient.php">
    <label for="user">Usuario:</label>
    <input type="text" value="<?=$userToUpdate->getUser()?>" name="user" id="user">
    <label for="password">Password:</label>
    <input type="text" value="<?=$userToUpdate->getPassword()?>" name="password" id="password">
    <input type="hidden" name="usuario" value="<?=$userName?>"/>
    <input type="submit" value="Enviar" name="enviar">
</form>
</body>
</html>
