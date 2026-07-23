<?php

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre_hotel"];
    $ubicacion = $_POST["ubicacion_hotel"];
    $habitaciones = $_POST["habitaciones"];
    $tarifa = $_POST["tarifa"];

    if (
        empty($nombre) ||
        empty($ubicacion) ||
        empty($habitaciones) ||
        empty($tarifa)
    ) {
        echo "Debes completar todos los datos del hotel.";
    } else {

        $sql = "INSERT INTO hotel (nombre, ubicacion, habitaciones_disponibles, tarifa_noche)
                VALUES ('$nombre', '$ubicacion', '$habitaciones', '$tarifa')";

        if (mysqli_query($conexion, $sql)) {
            echo "Hotel registrado correctamente.";
        } else {
            echo "Error al registrar el hotel: " . mysqli_error($conexion);
        }
    }

} else {
    echo "Debes ingresar los datos desde el formulario de hoteles.";
}

mysqli_close($conexion);

?>