<?php

include("conexion.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas de la agencia</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<header class="encabezado-consultas">
    <h1>Consultas de la agencia</h1>
    <p>Información registrada en la base de datos AGENCIA.</p>
</header>

<main class="contenedor-consultas">

    <section class="tabla-seccion">

        <h2>Vuelos registrados</h2>

        <?php

        $consultaVuelos = "SELECT * FROM vuelo";
        $resultadoVuelos = mysqli_query($conexion, $consultaVuelos);

        if (mysqli_num_rows($resultadoVuelos) > 0) {

            echo "<div class='tabla-responsive'>";
            echo "<table class='tabla-datos'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Origen</th>";
            echo "<th>Destino</th>";
            echo "<th>Fecha</th>";
            echo "<th>Plazas</th>";
            echo "<th>Precio</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($vuelo = mysqli_fetch_assoc($resultadoVuelos)) {

                echo "<tr>";
                echo "<td>" . $vuelo["id_vuelo"] . "</td>";
                echo "<td>" . $vuelo["origen"] . "</td>";
                echo "<td>" . $vuelo["destino"] . "</td>";
                echo "<td>" . $vuelo["fecha"] . "</td>";
                echo "<td>" . $vuelo["plazas_disponibles"] . "</td>";
                echo "<td>$" . number_format($vuelo["precio"], 0, ",", ".") . "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

        } else {

            echo "<p>No existen vuelos registrados.</p>";
        }

        ?>

    </section>

    <section class="tabla-seccion">

        <h2>Hoteles registrados</h2>

        <?php

        $consultaHoteles = "SELECT * FROM hotel";
        $resultadoHoteles = mysqli_query($conexion, $consultaHoteles);

        if (mysqli_num_rows($resultadoHoteles) > 0) {

            echo "<div class='tabla-responsive'>";
            echo "<table class='tabla-datos'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Nombre</th>";
            echo "<th>Ubicación</th>";
            echo "<th>Habitaciones</th>";
            echo "<th>Tarifa por noche</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($hotel = mysqli_fetch_assoc($resultadoHoteles)) {

                echo "<tr>";
                echo "<td>" . $hotel["id_hotel"] . "</td>";
                echo "<td>" . $hotel["nombre"] . "</td>";
                echo "<td>" . $hotel["ubicacion"] . "</td>";
                echo "<td>" . $hotel["habitaciones_disponibles"] . "</td>";
                echo "<td>$" . number_format($hotel["tarifa_noche"], 0, ",", ".") . "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

        } else {

            echo "<p>No existen hoteles registrados.</p>";
        }

        ?>

    </section>

    <section class="tabla-seccion">

        <h2>Reservas registradas</h2>

        <?php

        $consultaReservas = "SELECT * FROM reserva";
        $resultadoReservas = mysqli_query($conexion, $consultaReservas);

        if (mysqli_num_rows($resultadoReservas) > 0) {

            echo "<div class='tabla-responsive'>";
            echo "<table class='tabla-datos'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>ID Reserva</th>";
            echo "<th>ID Cliente</th>";
            echo "<th>Fecha</th>";
            echo "<th>ID Vuelo</th>";
            echo "<th>ID Hotel</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($reserva = mysqli_fetch_assoc($resultadoReservas)) {

                echo "<tr>";
                echo "<td>" . $reserva["id_reserva"] . "</td>";
                echo "<td>" . $reserva["id_cliente"] . "</td>";
                echo "<td>" . $reserva["fecha_reserva"] . "</td>";
                echo "<td>" . $reserva["id_vuelo"] . "</td>";
                echo "<td>" . $reserva["id_hotel"] . "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

        } else {

            echo "<p>No existen reservas registradas.</p>";
        }

        ?>

    </section>

    <a class="boton-volver" href="index.php">Volver a la página principal</a>

</main>

</body>

</html>

<?php

mysqli_close($conexion);

?>