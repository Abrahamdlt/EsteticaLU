<?php
// =========================================
// Estética LU · Cerrar sesión (H1) — solo POST
// =========================================
// Por POST (botón "Salir" del menú): una imagen o un enlace de otro sitio no pueden sacarte.
require __DIR__ . '/partes/arranque.php';
solo_post();

$_SESSION = [];                 // se olvida quién eras (uid y nombre)
session_regenerate_id(true);    // id de sesión nuevo; true = borra el archivo de la sesión anterior

avisar('exito', 'Cerraste sesión.');
ir_a('login.php');
