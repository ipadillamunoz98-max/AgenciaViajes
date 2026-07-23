<?php

require_once __DIR__ . "/configurar_sesion.php";
session_start();

$paquetesValidos = [1, 2, 3, 4, 5];

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($id === false || $id === null || !in_array($id, $paquetesValidos, true)) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

if (isset($_SESSION["carrito"][$id])) {
    $_SESSION["carrito"][$id]++;
} else {
    $_SESSION["carrito"][$id] = 1;
}

header("Location: index.php");
exit();