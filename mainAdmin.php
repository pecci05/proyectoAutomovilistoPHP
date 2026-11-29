<?php


use Dwes\AlquilerMovilidad\BicicletaElectrica;
use Dwes\AlquilerMovilidad\CocheElectrico;
use Dwes\AlquilerMovilidad\Patinete;

require "./Dwes/AlquilerMovilidad/Patinete.php";
require "./Dwes/AlquilerMovilidad/BicicletaElectrica.php";
require "./Dwes/AlquilerMovilidad/CocheElectrico.php";
require "./Dwes/AlquilerMovilidad/Cliente.php";

session_start();

$vehiculos = [];
$usuarios = [];

if (isset($_SESSION['vehiculos'])){
    $vehiculos = $_SESSION['vehiculos'];
    $usuarios = $_SESSION['usuarios'];
}else{
    array_push($vehiculos,
        new Patinete("Patinete Xiaomi Mi Electric Pro 2", 23, 3.5, 45),
        new BicicletaElectrica("Bici Eléctrica Orbea Vibe", 24, 15, 3, "Urbana"),
        new CocheElectrico("Tesla Model 3", 26, 49.99, "Tesla Model 3 Standard Range", 5, 5),
        new Patinete("Patinete Xiaomi Pro 2", 23, 3.5, 45),
        new CocheElectrico("Tesla Model 3", 26, 49.99, "Tesla Model 3 SR", 5, 5),
        new BicicletaElectrica("Orbea Vibe", 24, 15, 3, "Urbana"),
        new Patinete("Ninebot Max", 4, 3, 65)
    );

    $_SESSION['vehiculos'] = $vehiculos;
}
?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>BIENVENIDO ADMIN</h1>
    <a href="formCreateClient.php">Agregar usuario</a> <br>
<?php
foreach ($usuarios as $usuario){
    echo "<a href='formUpdateClient.php?user={$usuario->getUser()}'> " . $usuario->getUser() . "</a> <a title='" . $usuario->getUser() . "'  id='borrar'> Eliminar </a> <br> " ;
}

?>



    <script>
        const usuarios = document.querySelectorAll("#borrar");

        for (const usuario of usuarios){
            usuario.addEventListener('click',() => {
                aceptarBorrado(usuario.title);
            })
        }


        function aceptarBorrado(name){
            if (confirm("Seguro que quieres borrar al usuario " + name)){
                location.href = "removeCliente.php?user=" + name;
            }
        }

    </script>
</body>
</html>
