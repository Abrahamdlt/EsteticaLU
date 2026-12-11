<?php
// =========================================
// Estética LU · Agenda del día (H8)
// =========================================
//   index.php                    → hoy
//   index.php?fecha=2026-12-15   → ese día
// Citas del día ordenadas por hora, con botones para marcarlas como atendidas o canceladas.
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';

$fecha = es_fecha(texto($_GET, 'fecha')) ? texto($_GET, 'fecha') : date('Y-m-d');
$dia = new DateTime($fecha);
$anterior  = (clone $dia)->modify('-1 day')->format('Y-m-d');
$siguiente = (clone $dia)->modify('+1 day')->format('Y-m-d');
$esHoy = $fecha === date('Y-m-d');

$consulta = $conexion->prepare(
    "SELECT c.id, c.fecha, c.hora_inicio, c.hora_fin, c.precio, c.estado, c.notas,
            cl.nombre AS cliente, cl.telefono, s.nombre AS servicio
       FROM citas c
       JOIN clientes  cl ON cl.id = c.cliente_id
       JOIN servicios s  ON s.id  = c.servicio_id
      WHERE c.usuario_id = ? AND c.fecha = ?
      ORDER BY c.hora_inicio"
);
$consulta->bind_param('is', $usuarioId, $fecha);
$consulta->execute();
$citas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();
$conexion->close();

// Conteo por estado para el resumen del día
$cuenta = array_count_values(array_column($citas, 'estado')) + ['pendiente' => 0, 'atendida' => 0, 'cancelada' => 0];

$titulo = 'Agenda';
$activa = 'index.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo"><?= $esHoy ? 'Agenda de hoy' : 'Agenda' ?></h1>
            <p class="subtitulo"><?= e(ucfirst(fecha_larga($fecha))) ?></p>
        </div>
        <a class="boton boton--primario" href="cita_form.php?fecha=<?= e($fecha) ?>">Nueva cita</a>
    </div>

    <nav class="agenda-nav" aria-label="Cambiar de día">
        <a class="boton boton--secundario boton--chico" href="index.php?fecha=<?= e($anterior) ?>">← Día anterior</a>
        <form class="agenda-nav__fecha" method="get" action="index.php">
            <label class="visualmente-oculto" for="fecha">Ir a la fecha</label>
            <input class="campo__control" type="date" id="fecha" name="fecha" value="<?= e($fecha) ?>">
            <button class="boton boton--secundario boton--chico" type="submit">Ir</button>
        </form>
        <?php if (!$esHoy): ?>
            <a class="boton boton--secundario boton--chico" href="index.php">Hoy</a>
        <?php endif; ?>
        <a class="boton boton--secundario boton--chico" href="index.php?fecha=<?= e($siguiente) ?>">Día siguiente →</a>
    </nav>

    <?php mostrar_aviso(); ?>

    <?php if (!$citas): ?>
        <div class="vacio tarjeta">
            <p>No hay citas para este día.</p>
            <a class="boton boton--primario" href="cita_form.php?fecha=<?= e($fecha) ?>">Agendar una cita</a>
        </div>
    <?php else: ?>
        <p class="resumen-dia">
            <?= count($citas) ?> cita<?= count($citas) === 1 ? '' : 's' ?>:
            <?= $cuenta['pendiente'] ?> pendiente<?= $cuenta['pendiente'] === 1 ? '' : 's' ?>,
            <?= $cuenta['atendida'] ?> atendida<?= $cuenta['atendida'] === 1 ? '' : 's' ?>,
            <?= $cuenta['cancelada'] ?> cancelada<?= $cuenta['cancelada'] === 1 ? '' : 's' ?>.
        </p>
        <ul class="lista-filas">
            <?php
            $volver = 'agenda';
            foreach ($citas as $c) {
                require __DIR__ . '/partes/tarjeta_cita.php';
            }
            ?>
        </ul>
    <?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
