<?php

require_once __DIR__ . "/configurar_sesion.php";
session_start();

unset($_SESSION["carrito"]);

header("Location: carrito.php");
exit();