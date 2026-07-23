<?php

// Tiempo de duración de la sesión (1 hora)
$tiempoSesion = 3600;

// Configuración de la sesión
ini_set("session.gc_maxlifetime", (string)$tiempoSesion);

// Configuración de la cookie de sesión
session_set_cookie_params([
    "lifetime" => $tiempoSesion,
    "path" => "/",
    "secure" => false,      // En localhost. En un servidor con HTTPS sería true.
    "httponly" => true,     // Evita acceso desde JavaScript.
    "samesite" => "Lax"     // Ayuda a prevenir ataques CSRF.
]);