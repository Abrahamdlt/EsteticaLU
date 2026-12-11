<?php
// =========================================
// Estética LU · Borrar cita (H6)
// =========================================
//   GET  cita_borrar.php?id=8   → muestra la cita y pregunta "¿Seguro?"
//   POST (id)                   → borra (solo si es mía) y regresa a la lista
// Borrar nunca va por GET: un enlace o un buscador que siga enlaces no debe poder borrar nada.
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';

$id = $_SERVER['REQUEST_METHOD'] === 'POST' ? id_de($_POST) : id_de($_GET);

$consulta = $conexion->prepare(
    'SELECT c.fecha, c.hora_inicio, c.hora_fin, c.precio, c.estado, cl.nombre AS cliente, s.nombre AS servicio
       FROM citas c
       JOIN clientes  cl ON cl.id = c.cliente_id
       JOIN servicios s  ON s.id  = c.servicio_id
      WHERE c.id = ? AND c.usuario_id = ?'
);
$consulta->bind_param('ii', $id, $usuarioId);
$consulta->execute();
$cita = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$cita) {
    avisar('error', 'Cita no encontrada.');
    ir_a('citas.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consulta = $conexion->prepare('DELETE FROM citas WHERE id = ? AND usuario_id = ?');
    $consulta->bind_param('ii', $id, $usuarioId);
    $consulta->execute();
    $consulta->close();
    $conexion->close();
    avisar('exito', 'Cita borrada.');
    ir_a('citas.php');
}
$conexion->close();

$titulo = 'Borrar cita';
$activa = 'citas.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <h1 class="titulo">Borrar cita</h1>
    <p class="subtitulo"><a href="citas.php">← Volver a citas</a></p>

    <section class="tarjeta confirmacion">
        <h2 class="fila__titulo"><?= e($cita['cliente']) ?> · <?= e($cita['servicio']) ?></h2>
        <p class="fila__meta">
            <?= e(fecha_larga($cita['fecha'])) ?>, de <?= e(hora($cita['hora_inicio'])) ?> a <?= e(hora($cita['hora_fin'])) ?>
            · <?= e(dinero($cita['precio'])) ?>
        </p>
        <p><span class="insignia insignia--<?= e($cita['estado']) ?>"><?= e(ESTADOS[$cita['estado']]) ?></span></p>
        <p>¿Seguro que quieres borrar esta cita? No se puede deshacer. Si el cliente no vino, mejor <strong>cancélala</strong>: así queda en el historial.</p>
        <form class="formulario__acciones" method="post" action="cita_borrar.php">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="boton boton--peligro" type="submit">Sí, borrar</button>
            <a class="boton boton--secundario" href="citas.php">No, volver</a>
        </form>
    </section>
<?php require __DIR__ . '/partes/pie.php'; ?>
