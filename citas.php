<?php
// =========================================
// Estética LU · Todas las citas (H6)
// =========================================
// Lista de todas mis citas, de la más reciente a la más antigua.
// La búsqueda y los filtros llegan en la iteración 3 (H9).
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';

$consulta = $conexion->prepare(
    "SELECT c.id, c.fecha, c.hora_inicio, c.hora_fin, c.precio, c.estado, c.notas,
            cl.nombre AS cliente, cl.telefono, s.nombre AS servicio
       FROM citas c
       JOIN clientes  cl ON cl.id = c.cliente_id
       JOIN servicios s  ON s.id  = c.servicio_id
      WHERE c.usuario_id = ?
      ORDER BY c.fecha DESC, c.hora_inicio"
);
$consulta->bind_param('i', $usuarioId);
$consulta->execute();
$citas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();
$conexion->close();

$titulo = 'Citas';
$activa = 'citas.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo">Todas las citas</h1>
            <p class="subtitulo"><?= count($citas) ?> cita<?= count($citas) === 1 ? '' : 's' ?> registrada<?= count($citas) === 1 ? '' : 's' ?>.</p>
        </div>
        <a class="boton boton--primario" href="cita_form.php">Nueva cita</a>
    </div>

    <?php mostrar_aviso(); ?>

    <?php if (!$citas): ?>
        <div class="vacio tarjeta">
            <p>Aún no tienes citas registradas.</p>
        </div>
    <?php else: ?>
        <ul class="lista-filas">
            <?php
            $volver = 'citas';
            $mostrarFecha = true;
            foreach ($citas as $c) {
                require __DIR__ . '/partes/tarjeta_cita.php';
            }
            ?>
        </ul>
    <?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
