<?php

require_once __DIR__ . "/configurar_sesion.php";
session_start();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (
    $id !== false &&
    $id !== null &&
    isset($_SESSION["carrito"][$id])
) {
    unset($_SESSION["carrito"][$id]);
}

header("Location: carrito.php");
exit();