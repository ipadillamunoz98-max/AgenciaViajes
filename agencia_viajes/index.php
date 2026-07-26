<?php
require_once __DIR__ . "/configurar_sesion.php";

session_start();

function filtrarDato($dato)
{
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato);
    return $dato;
}

function mostrarNotificacion($titulo, $mensaje)
{
    return "
    <div class='notification'>
        <h4>$titulo</h4>
        <p>$mensaje</p>
    </div>";
}

class PaqueteViaje
{
    private $id;
    private $hotel;
    private $ciudad;
    private $pais;
    private $fechaViaje;
    private $duracionViaje;
    private $precio;

    public function __construct($id, $hotel, $ciudad, $pais, $fechaViaje, $duracionViaje, $precio)
    {
        $this->id = $id;
        $this->hotel = $hotel;
        $this->ciudad = $ciudad;
        $this->pais = $pais;
        $this->fechaViaje = $fechaViaje;
        $this->duracionViaje = $duracionViaje;
        $this->precio = $precio;
    }

    public function coincideBusqueda($ciudadBuscada, $paisBuscado, $hotelBuscado, $fechaBuscada, $duracionBuscada)
    {
        $ciudadBuscada = strtolower($ciudadBuscada);
        $paisBuscado = strtolower($paisBuscado);
        $hotelBuscado = strtolower($hotelBuscado);

        $ciudadPaquete = strtolower($this->ciudad);
        $paisPaquete = strtolower($this->pais);
        $hotelPaquete = strtolower($this->hotel);

        if (
            empty($ciudadBuscada) &&
            empty($paisBuscado) &&
            empty($hotelBuscado) &&
            empty($fechaBuscada) &&
            empty($duracionBuscada)
        ) {
            return true;
        }

        if (!empty($ciudadBuscada) && $ciudadBuscada != $ciudadPaquete) {
            return false;
        }

        if (!empty($paisBuscado) && $paisBuscado != $paisPaquete) {
            return false;
        }

        if (!empty($hotelBuscado) && $hotelBuscado != $hotelPaquete) {
            return false;
        }

        if (!empty($fechaBuscada) && $fechaBuscada != $this->fechaViaje) {
            return false;
        }

        if (!empty($duracionBuscada) && $duracionBuscada != $this->duracionViaje) {
            return false;
        }

        return true;
    }

    public function mostrarInformacion()
    {
        return "
        <div class='package'>
            <h3>{$this->ciudad}, {$this->pais}</h3>
            <p><strong>Hotel:</strong> {$this->hotel}</p>
            <p><strong>Fecha de viaje:</strong> {$this->fechaViaje}</p>
            <p><strong>Duración:</strong> {$this->duracionViaje} días</p>
            <p><strong>Precio:</strong> {$this->precio}</p>
            <a class='boton-carrito' href='agregar.php?id={$this->id}'>Agregar al carrito</a>
        </div>";
    }
}

$paquetesDisponibles = [
    new PaqueteViaje(1, "Hotel Nakamura", "Tokio", "Japón", "2026-06-26", 5, 1250000),
    new PaqueteViaje(2, "Hotel Sakura", "Tokio", "Japón", "2026-07-10", 7, 1580000),
    new PaqueteViaje(3, "Hotel Kyoto Garden", "Kioto", "Japón", "2026-08-15", 6, 1680000),
    new PaqueteViaje(4, "Hotel Osaka Center", "Osaka", "Japón", "2026-09-05", 4, 2100000),
    new PaqueteViaje(5, "Hotel Fuji View", "Yamanashi", "Japón", "2026-10-12", 5, 1380000)
];

$mensajeResultado = "";
$resultadosBusqueda = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ciudad = filtrarDato($_POST["ciudad"]);
    $pais = filtrarDato($_POST["pais"]);
    $hotel = filtrarDato($_POST["hotel"]);
    $fecha = filtrarDato($_POST["fecha"]);
    $duracion = filtrarDato($_POST["duracion"]);

    foreach ($paquetesDisponibles as $paquete) {

        if ($paquete->coincideBusqueda($ciudad, $pais, $hotel, $fecha, $duracion)) {
            $resultadosBusqueda[] = $paquete;
        }
    }

    if (!empty($resultadosBusqueda)) {

    if (
        empty($ciudad) &&
        empty($pais) &&
        empty($hotel) &&
        empty($fecha) &&
        empty($duracion)
    ) {
        $mensajeResultado = "Mostrando todos los paquetes turísticos disponibles en Japón.";
    } elseif (!empty($ciudad)) {
        $mensajeResultado = "Mostrando paquetes disponibles para " . $ciudad . ".";
    } elseif (!empty($pais)) {
        $mensajeResultado = "Mostrando paquetes disponibles para " . $pais . ".";
    } elseif (!empty($hotel)) {
        $mensajeResultado = "Mostrando paquetes disponibles para el hotel " . $hotel . ".";
    } elseif (!empty($fecha)) {
        $mensajeResultado = "Mostrando paquetes disponibles para la fecha seleccionada.";
    } elseif (!empty($duracion)) {
        $mensajeResultado = "Mostrando paquetes disponibles para una duración de " . $duracion . " días.";
    }

} else {
    $mensajeResultado = "No se encontraron paquetes para los criterios ingresados.";
}
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agencia de Viajes</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>


    <div id="notifications-container">

        <?php

        echo mostrarNotificacion(
            "Oferta Especial",
            "20% de descuento en paquetes turísticos seleccionados."
        );

        echo mostrarNotificacion(
            "Últimos Cupos",
            "Reserva hoy tu viaje a Japón antes de agotar disponibilidad."
        );

        echo mostrarNotificacion(
            "Promoción Hotel",
            "Hospédate 5 noches y paga solo 4 en hoteles asociados."
        );

        ?>

    </div>

    <header>
        <h1>Agencia de Viajes</h1>
        <p>Busca destinos, hoteles y promociones para planificar tu próximo viaje.</p>
        <a class="enlace-carrito" href="carrito.php">🛒Ver carrito</a>
        <a class="enlace-carrito" href="consultas.php">Ver vuelos y hoteles</a>
        <a class="enlace-carrito" href="consulta_avanzada.php">Consulta avanzada</a>
    </header>

    <main>

        <section class="search-container">

            <h2>Filtro de búsqueda de vuelos y paquetes turísticos</h2>
            <p>Busca vuelos y paquetes turísticos según el destino y la fecha de viaje.</p>

            <form action="index.php" method="post">
                <label for="ciudad">Ciudad</label>
                <input type="text" id="ciudad" name="ciudad" placeholder="Ciudad">

                <label for="pais">País</label>
                <input type="text" id="pais" name="pais" placeholder="País">

                <label for="hotel">Hotel</label>
                <input type="text" id="hotel" name="hotel" placeholder="Hotel">

                <label for="fecha">Fecha de viaje</label>
                <input type="date" id="fecha" name="fecha">

                <label for="duracion">Duración (días)</label>
                <input type="number" id="duracion" name="duracion" placeholder="Duración en días">

                <button type="submit">Buscar paquete</button>

            </form>

        </section>

        <section id="results-container">
            <?php
            if (!empty($mensajeResultado)) {
                echo "<p class='resultado'>$mensajeResultado</p>";
                }
            if (!empty($resultadosBusqueda)) {
                foreach ($resultadosBusqueda as $paquete) {
            echo $paquete->mostrarInformacion();
            }
            
            } else {
                echo "<p class='mensaje-inicial'>Presiona el botón Buscar paquete para ver las opciones disponibles para Japón.</p>";
                }
            ?>

        </section>

        <section class="gestion-introduccion">
            <h2>Gestión de servicios turísticos</h2>
            <p>
                En esta sección se pueden registrar vuelos, hoteles y reservas
                en la base de datos AGENCIA.
            </p>
        </section>

        <section class="form-container">

            <h2>Registrar vuelo</h2>

            <form action="guardar_vuelo.php" method="post" onsubmit="return validarVuelo()">

            <label for="origen">Origen</label>
            <input type="text" id="origen" name="origen" placeholder="Ej: Santiago" required>

            <label for="destino">Destino</label>
            <input type="text" id="destino" name="destino" placeholder="Ej: Tokio" required>

            <label for="fecha_vuelo">Fecha del vuelo</label>
            <input type="date" id="fecha_vuelo" name="fecha_vuelo" required>

            <label for="plazas">Plazas disponibles</label>
            <input type="number" id="plazas" name="plazas" placeholder="Ej: 20" required>

            <label for="precio_vuelo">Precio</label>
            <input type="number" id="precio_vuelo" name="precio_vuelo" placeholder="Ej: 1250000" required>

            <button type="submit">Registrar vuelo</button>

            </form>

        </section>

        <section class="form-container">

            <h2>Registrar hotel</h2>

            <form action="guardar_hotel.php" method="post" onsubmit="return validarHotel()">

            <label for="nombre_hotel">Nombre del hotel</label>
            <input
                type="text"
                id="nombre_hotel"
                name="nombre_hotel"
                placeholder="Ej: Hotel Sakura"
                required
            >

            <label for="ubicacion_hotel">Ubicación</label>
            <input
                type="text"
                id="ubicacion_hotel"
                name="ubicacion_hotel"
                placeholder="Ej: Tokio"
                required
            >

            <label for="habitaciones">Habitaciones disponibles</label>
            <input
                type="number"
                id="habitaciones"
                name="habitaciones"
                placeholder="Ej: 15"
                required
            >

            <label for="tarifa">Tarifa por noche</label>
            <input
                type="number"
                id="tarifa"
                name="tarifa"
                placeholder="Ej: 85000"
                required
            >

            <button type="submit">Registrar hotel</button>

            </form>

        </section>

        <section class="form-container">

            <h2>Registrar reserva</h2>

            <form action="guardar_reserva.php" method="post" onsubmit="return validarReserva()">

            <label for="id_cliente">ID del cliente</label>
            <input
                type="number"
                id="id_cliente"
                name="id_cliente"
                placeholder="Ej: 1"
                required
            >

            <label for="fecha_reserva">Fecha de reserva</label>
            <input
                type="date"
                id="fecha_reserva"
                name="fecha_reserva"
                required
            >

            <label for="id_vuelo">ID del vuelo</label>
            <input
                type="number"
                id="id_vuelo"
                name="id_vuelo"
                placeholder="Ej: 1"
                required
            >

            <label for="id_hotel">ID del hotel</label>
            <input
                type="number"
                id="id_hotel"
                name="id_hotel"
                placeholder="Ej: 1"
                required
            >

            <button type="submit">Registrar reserva</button>

            </form>

        </section>

    </main>

<script>

function validarVuelo() {

    let origen = document.getElementById("origen").value;
    let destino = document.getElementById("destino").value;
    let fecha = document.getElementById("fecha_vuelo").value;
    let plazas = document.getElementById("plazas").value;
    let precio = document.getElementById("precio_vuelo").value;

    if (origen === "" || destino === "" || fecha === "" || plazas === "" || precio === "") {
        alert("Debes completar todos los datos del vuelo.");
        return false;
    }

    if (plazas <= 0) {
        alert("Las plazas disponibles deben ser mayores a cero.");
        return false;
    }

    if (precio <= 0) {
        alert("El precio debe ser mayor a cero.");
        return false;
    }

    return true;
}

</script>

<script>

function validarHotel() {

    let nombre = document.getElementById("nombre_hotel").value;
    let ubicacion = document.getElementById("ubicacion_hotel").value;
    let habitaciones = document.getElementById("habitaciones").value;
    let tarifa = document.getElementById("tarifa").value;

    if (nombre === "" || ubicacion === "" || habitaciones === "" || tarifa === "") {
        alert("Debes completar todos los datos del hotel.");
        return false;
    }

    if (habitaciones <= 0) {
        alert("Las habitaciones disponibles deben ser mayores a cero.");
        return false;
    }

    if (tarifa <= 0) {
        alert("La tarifa debe ser mayor a cero.");
        return false;
    }

    return true;
}

</script>

<script>

function validarReserva() {

    let cliente = document.getElementById("id_cliente").value;
    let fecha = document.getElementById("fecha_reserva").value;
    let vuelo = document.getElementById("id_vuelo").value;
    let hotel = document.getElementById("id_hotel").value;

    if (
        cliente === "" ||
        fecha === "" ||
        vuelo === "" ||
        hotel === ""
    ) {
        alert("Debes completar todos los datos de la reserva.");
        return false;
    }

    if (cliente <= 0 || vuelo <= 0 || hotel <= 0) {
        alert("Los identificadores deben ser mayores a cero.");
        return false;
    }

    return true;
}

</script>

</body>

</html>
