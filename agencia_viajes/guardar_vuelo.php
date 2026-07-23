<?php

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $origen = $_POST["origen"];
    $destino = $_POST["destino"];
    $fecha = $_POST["fecha_vuelo"];
    $plazas = $_POST["plazas"];
    $precio = $_POST["precio_vuelo"];

    if (
        empty($origen) ||
        empty($destino) ||
        empty($fecha) ||
        empty($plazas) ||
        empty($precio)
    ) {
        echo "Debes completar todos los datos del vuelo.";
    } else {

        $sql = "INSERT INTO vuelo (origen, destino, fecha, plazas_disponibles, precio)
                VALUES ('$origen', '$destino', '$fecha', '$plazas', '$precio')";

        if (mysqli_query($conexion, $sql)) {
            echo "Vuelo registrado correctamente.";
        } else {
            echo "Error al registrar el vuelo: " . mysqli_error($conexion);
        }
    }

} else {
    echo "Debes ingresar los datos desde el formulario de vuelos.";
}

mysqli_close($conexion);

?>