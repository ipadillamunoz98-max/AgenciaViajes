<?php

require_once __DIR__ . "/configurar_sesion.php";

session_start();

$paquetesDisponibles = [
    1 => ["hotel" => "Hotel Nakamura", "ciudad" => "Tokio", "pais" => "Japón", "fecha" => "2026-06-26", "duracion" => 5, "precio" => 1250000],
    2 => ["hotel" => "Hotel Sakura", "ciudad" => "Tokio", "pais" => "Japón", "fecha" => "2026-07-10", "duracion" => 7, "precio" => 1580000],
    3 => ["hotel" => "Hotel Kyoto Garden", "ciudad" => "Kioto", "pais" => "Japón", "fecha" => "2026-08-15", "duracion" => 6, "precio" => 1680000],
    4 => ["hotel" => "Hotel Osaka Center", "ciudad" => "Osaka", "pais" => "Japón", "fecha" => "2026-09-05", "duracion" => 4, "precio" => 2100000],
    5 => ["hotel" => "Hotel Fuji View", "ciudad" => "Yamanashi", "pais" => "Japón", "fecha" => "2026-10-12", "duracion" => 5, "precio" => 1380000]
];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carrito de reservas</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<header>
    <h1>🛒 Carrito de reservas</h1>
    <a class="enlace-carrito" href="index.php">Volver a la búsqueda</a>
</header>

<main>

<?php

if (empty($_SESSION["carrito"])) {
    echo "El carrito está vacío.";
} else {
    $total = 0;
    foreach ($_SESSION["carrito"] as $id => $cantidad) {

    if (!isset($paquetesDisponibles[$id])) {
        unset($_SESSION["carrito"][$id]);
        continue;
    }
    
         $precio = $paquetesDisponibles[$id]["precio"];
         $subtotal = $precio * $cantidad;
         $total = $total + $subtotal;
    
        echo "<div class='item-carrito'>";

        echo "<h3>" . $paquetesDisponibles[$id]["hotel"] . "</h3>";
        echo "<p>Destino: " . $paquetesDisponibles[$id]["ciudad"] . ", " . $paquetesDisponibles[$id]["pais"] . "</p>";
        echo "<p>Fecha: " . $paquetesDisponibles[$id]["fecha"] . "</p>";
        echo "<p>Duración: " . $paquetesDisponibles[$id]["duracion"] . " días</p>";
        echo "<p>Precio: " . $paquetesDisponibles[$id]["precio"] . "</p>";
        echo "<p>Cantidad: " . $cantidad . "</p>";
        echo "<p>Subtotal: $" . $subtotal . "</p>";
        echo "<a class='boton-eliminar' href='eliminar.php?id=" . $id . "'>Eliminar</a>";
        echo "</div>";
    }
    
    echo "<h2 class='total-carrito'>Total: $" . $total . "</h2>";
    echo "<a class='boton-vaciar' href='vaciar.php'>Vaciar Carrito</a>";
}

?>

</main>

</body>
</html>
