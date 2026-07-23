<?php

$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "agencia";

$conexion = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>