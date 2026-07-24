<?php

include("conexion.php");

$sql = 
"   SELECT
        h.id_hotel,
        h.nombre,
        COUNT(r.id_reserva) AS total_reservas
    FROM hotel AS h
    INNER JOIN reserva AS r
        ON r.id_hotel = h.id_hotel
    GROUP BY h.id_hotel, h.nombre
    HAVING total_reservas > 2
    ORDER BY total_reservas DESC
";

$resultado = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta avanzada</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<header class="encabezado-consultas">
    <h1>Consulta avanzada</h1>
    <p>Hoteles que tienen más de dos reservas asignadas.</p>
</header>

<main class="contenedor-consultas">

    <section class="tabla-seccion">

        <h2>Hoteles con más de dos reservas</h2>

        <?php

        if (mysqli_num_rows($resultado) > 0) {

            echo "<div class='tabla-responsive'>";
            echo "<table class='tabla-datos'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>Hotel</th>";
            echo "<th>Total de reservas</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($fila = mysqli_fetch_assoc($resultado)) {

                echo "<tr>";
                echo "<td>" . $fila["nombre"] . "</td>";
                echo "<td>" . $fila["total_reservas"] . "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

        } else {

            echo "<p>No existen hoteles con más de dos reservas.</p>";
        }

        ?>

    </section>

    <a class="boton-volver" href="index.php">Volver al inicio</a>

</main>

</body>

</html>

<?php

mysqli_close($conexion);

?>