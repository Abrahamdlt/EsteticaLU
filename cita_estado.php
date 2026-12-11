<?php
// =========================================
// Estética LU · Cambiar el estado de una cita (H7) — solo POST
// =========================================
// Recibe: id, estado (pendiente | atendida | cancelada) y volver (agenda | citas).
// Cancelar libera el horario. Si una cita cancelada se reactiva, se vuelve a revisar
// que su horario siga libre (alguien pudo haber agendado en ese hueco).
require __DIR__ . '/partes/sesion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';
require __DIR__ . '/partes/citas.php';
solo_post();
require __DIR__ . '/conexion.php';

$id     = id_de($_POST);
$estado = texto($_POST, 'estado');

$consulta = $conexion->prepare('SELECT fecha, hora_inicio, hora_fin, estado FROM citas WHERE id = ? AND usuario_id = ?');
$consulta->bind_param('ii', $id, $usuarioId);
$consulta->execute();
$cita = $consulta->get_result()->fetch_assoc();
$consulta->close();

// A dónde regresar: solo dos destinos posibles (nunca una URL que mande el formulario)
$volver = texto($_POST, 'volver') === 'citas' || !$cita ? 'citas.php' : 'index.php?fecha=' . urlencode($cita['fecha']);

if (!$cita) {
    avisar('error', 'Cita no encontrada.');
    ir_a($volver);
}
if (!array_key_exists($estado, ESTADOS)) {   // lista blanca
    avisar('error', 'Estado no válido.');
    ir_a($volver);
}

if ($cita['estado'] === 'cancelada' && $estado !== 'cancelada') {
    $choque = buscar_empalme($conexion, $usuarioId, $cita['fecha'], $cita['hora_inicio'], $cita['hora_fin'], $id);
    if ($choque) {
        avisar('error', 'No se puede reactivar. ' . mensaje_empalme($choque));
        ir_a($volver);
    }
}

$consulta = $conexion->prepare('UPDATE citas SET estado = ? WHERE id = ? AND usuario_id = ?');
$consulta->bind_param('sii', $estado, $id, $usuarioId);
$consulta->execute();
$consulta->close();
$conexion->close();

avisar('exito', 'La cita de las ' . hora($cita['hora_inicio']) . ' quedó como ' . mb_strtolower(ESTADOS[$estado]) . '.');
ir_a($volver);
