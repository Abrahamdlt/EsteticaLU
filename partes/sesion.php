<?php
// =========================================
// Estética LU · Sesión
// =========================================
// Lo incluye TODA página privada como primera línea.
//
// Iteración 1 (temporal): todavía no hay registro ni login, así que todas las páginas
// trabajan con la cuenta 1 (db.sql la crea). Aun así, cada consulta ya filtra con
// AND usuario_id = ? para que en la iteración 2 solo cambie este archivo:
// sin sesión → login.php; con sesión → $usuarioId = $_SESSION['uid'].

date_default_timezone_set('America/Mexico_City');   // "hoy" es hoy en Jalisco, no en el servidor
session_start();

$usuarioId = 1;
