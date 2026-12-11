<?php
// =========================================
// Estética LU · Activar / desactivar un servicio (H3) — solo POST
// =========================================
// Un servicio desactivado ya no aparece al agendar, pero sus citas viejas lo conservan.
require __DIR__ . '/partes/sesion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';
solo_post();
require __DIR__ . '/conexion.php';

$id = id_de($_POST);
if ($id === null) {
    avisar('error', 'Servicio no encontrado.');
    ir_a('servicios.php');
}

// 1 - activo invierte el valor (1 → 0, 0 → 1). AND usuario_id = ?: solo mis servicios.
$consulta = $conexion->prepare('UPDATE servicios SET activo = 1 - activo WHERE id = ? AND usuario_id = ?');
$consulta->bind_param('ii', $id, $usuarioId);
$consulta->execute();
$cambio = $consulta->affected_rows === 1;
$consulta->close();
$conexion->close();

avisar($cambio ? 'exito' : 'error', $cambio ? 'Servicio actualizado.' : 'Servicio no encontrado.');
ir_a('servicios.php');
