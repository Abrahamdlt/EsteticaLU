<?php
// =========================================
// Estética LU · Guardia de las páginas privadas (H1)
// =========================================
// Primera línea de TODA página privada. Sin sesión → login.php.
// Con sesión → $usuarioId, el que usa cada consulta en su AND usuario_id = ?
// (nunca se toma de la URL ni de un formulario: solo de la sesión).
require_once __DIR__ . '/arranque.php';

if (!isset($_SESSION['uid'])) {
    ir_a('login.php');
}
$usuarioId = (int) $_SESSION['uid'];
