<?php
// =========================================
// Estética LU · Servicios (H3): lista
// =========================================
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';

// Mis servicios, primero los activos. COUNT de citas para saber cuáles se pueden borrar.
$consulta = $conexion->prepare(
    "SELECT s.id, s.nombre, s.duracion_min, s.precio, s.activo, COUNT(c.id) AS citas
       FROM servicios s
       LEFT JOIN citas c ON c.servicio_id = s.id
      WHERE s.usuario_id = ?
      GROUP BY s.id
      ORDER BY s.activo DESC, s.nombre"
);
$consulta->bind_param('i', $usuarioId);
$consulta->execute();
$servicios = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();
$conexion->close();

$titulo = 'Servicios';
$activa = 'servicios.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo">Servicios</h1>
            <p class="subtitulo">Lo que ofrece la estética, con su duración y precio.</p>
        </div>
        <a class="boton boton--primario" href="servicio_form.php">Nuevo servicio</a>
    </div>

    <?php mostrar_aviso(); ?>

    <?php if (!$servicios): ?>
        <div class="vacio tarjeta">
            <p>Aún no tienes servicios. Agrega el primero (por ejemplo, "Corte dama", 45 minutos).</p>
        </div>
    <?php else: ?>
        <ul class="lista-filas">
            <?php foreach ($servicios as $s): ?>
                <li class="fila tarjeta<?= $s['activo'] ? '' : ' fila--inactiva' ?>">
                    <div class="fila__principal">
                        <h2 class="fila__titulo"><?= e($s['nombre']) ?></h2>
                        <p class="fila__meta">
                            <?= e(duracion((int) $s['duracion_min'])) ?> · <?= e(dinero($s['precio'])) ?>
                            · <?= (int) $s['citas'] ?> cita<?= $s['citas'] == 1 ? '' : 's' ?>
                        </p>
                        <?php if (!$s['activo']): ?>
                            <span class="insignia insignia--cancelada">Desactivado</span>
                        <?php endif; ?>
                    </div>
                    <div class="fila__acciones">
                        <a class="boton boton--secundario boton--chico" href="servicio_form.php?id=<?= (int) $s['id'] ?>"
                           aria-label="Editar <?= e($s['nombre']) ?>">Editar</a>
                        <form class="en-linea" method="post" action="servicio_estado.php">
                            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                            <button class="boton boton--secundario boton--chico" type="submit">
                                <?= $s['activo'] ? 'Desactivar' : 'Activar' ?><span class="visualmente-oculto"> <?= e($s['nombre']) ?></span>
                            </button>
                        </form>
                        <a class="boton boton--peligro boton--chico" href="servicio_borrar.php?id=<?= (int) $s['id'] ?>"
                           aria-label="Borrar <?= e($s['nombre']) ?>">Borrar</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
