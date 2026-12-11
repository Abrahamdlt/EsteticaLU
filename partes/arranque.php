<?php
// =========================================
// Estética LU · Arranque de la sesión (todas las páginas: públicas y privadas)
// =========================================
date_default_timezone_set('America/Mexico_City');   // "hoy" es hoy en Jalisco, no en el servidor

// La cookie de sesión: JavaScript no la puede leer (httponly), no viaja en peticiones
// que otro sitio dispare con POST (samesite Lax) y, en DomCloud, solo viaja por HTTPS (secure).
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

require_once __DIR__ . '/ayudas.php';
