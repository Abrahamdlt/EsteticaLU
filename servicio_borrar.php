<?php
// =========================================
// Estética LU · Borrar servicio (H3)
// =========================================
//   GET  servicio_borrar.php?id=3   → pregunta "¿Seguro?"
//   POST (id)                       → borra y regresa a la lista
// Un servicio con citas NO se borra (la llave foránea es RESTRICT): se ofrece desactivarlo.
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';

$id = $_SERVER['REQUEST_METHOD'] === 'POST' ? id_de($_POST) : id_de($_GET);

$consulta = $conexion->prepare(
    'SELECT s.nombre, s.duracion_min, s.precio, s.activo,
            (SELECT COUNT(*) FROM citas c WHERE c.servicio_id = s.id) AS citas
       FROM servicios s
      WHERE s.id = ? AND s.usuario_id = ?'
);
$consulta->bind_param('ii', $id, $usuarioId);
$consulta->execute();
$servicio = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$servicio) {
    avisar('error', 'Servicio no encontrado.');
    ir_a('servicios.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $consulta = $conexion->prepare('DELETE FROM servicios WHERE id = ? AND usuario_id = ?');
        $consulta->bind_param('ii', $id, $usuarioId);
        $consulta->execute();
        $consulta->close();
        avisar('exito', 'Servicio borrado.');
    } catch (mysqli_sql_exception $ex) {
        if ($ex->getCode() !== 1451) {   // 1451 = una llave foránea RESTRICT impide borrar (tiene citas)
            throw $ex;
        }
        avisar('error', 'Este servicio ya tiene citas: desactívalo en lugar de borrarlo.');
    }
    ir_a('servicios.php');
}
$conexion->close();

$titulo = 'Borrar servicio';
$activa = 'servicios.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <h1 class="titulo">Borrar servicio</h1>
    <p class="subtitulo"><a href="servicios.php">← Volver a servicios</a></p>

    <section class="tarjeta confirmacion">
        <h2 class="fila__titulo"><?= e($servicio['nombre']) ?></h2>
        <p class="fila__meta"><?= e(duracion((int) $servicio['duracion_min'])) ?> · <?= e(dinero($servicio['precio'])) ?></p>

        <?php if ($servicio['citas'] > 0): ?>
            <p class="mensaje mensaje--aviso">
                Este servicio aparece en <?= (int) $servicio['citas'] ?> cita<?= $servicio['citas'] == 1 ? '' : 's' ?>, así que no se puede borrar.
                <?= $servicio['activo'] ? 'Desactívalo para que ya no aparezca al agendar.' : 'Ya está desactivado.' ?>
            </p>
            <div class="formulario__acciones">
                <?php if ($servicio['activo']): ?>
                    <form class="en-linea" method="post" action="servicio_estado.php">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <button class="boton boton--primario" type="submit">Desactivar servicio</button>
                    </form>
                <?php endif; ?>
                <a class="boton boton--secundario" href="servicios.php">Volver</a>
            </div>
        <?php else: ?>
            <p>¿Seguro que quieres borrar este servicio? No se puede deshacer.</p>
            <form class="formulario__acciones" method="post" action="servicio_borrar.php">
                <input type="hidden" name="id" value="<?= $id ?>">
                <button class="boton boton--peligro" type="submit">Sí, borrar</button>
                <a class="boton boton--secundario" href="servicios.php">No, volver</a>
            </form>
        <?php endif; ?>
    </section>
<?php require __DIR__ . '/partes/pie.php'; ?>
