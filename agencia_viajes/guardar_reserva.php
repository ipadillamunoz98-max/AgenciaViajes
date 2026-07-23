<?php

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idCliente = $_POST["id_cliente"];
    $fechaReserva = $_POST["fecha_reserva"];
    $idVuelo = $_POST["id_vuelo"];
    $idHotel = $_POST["id_hotel"];

    if (
        empty($idCliente) ||
        empty($fechaReserva) ||
        empty($idVuelo) ||
        empty($idHotel)
    ) {
        echo "Debes completar todos los datos de la reserva.";
    } else {

        $sql = "INSERT INTO reserva (id_cliente, fecha_reserva, id_vuelo, id_hotel)
            VALUES ('$idCliente', '$fechaReserva', '$idVuelo', '$idHotel')";

       try {

    if (mysqli_query($conexion, $sql)) {
        echo "Reserva registrada correctamente.";
    }

} catch (mysqli_sql_exception $error) {

    echo "No se pudo registrar la reserva. Verifica que el ID del vuelo y del hotel existan.";
}
    }

} else {
    echo "Debes ingresar los datos desde el formulario de reservas.";
}
mysqli_close($conexion);

?>