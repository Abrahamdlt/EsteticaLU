<?php
// =========================================
// Estética LU · Clientes (H4): lista
// =========================================
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require __DIR__ . '/partes/validacion.php';

// Búsqueda por nombre o teléfono (?q=)
$q = mb_substr(texto($_GET, 'q'), 0, 100);
$patron = '%' . addcslashes($q, '%_\\') . '%';     // con q vacío, '%%' coincide con todos

$consulta = $conexion->prepare(
    "SELECT cl.id, cl.nombre, cl.telefono, cl.correo, cl.notas, COUNT(c.id) AS citas
       FROM clientes cl
       LEFT JOIN citas c ON c.cliente_id = cl.id
      WHERE cl.usuario_id = ? AND (cl.nombre LIKE ? OR cl.telefono LIKE ?)
      GROUP BY cl.id
      ORDER BY cl.nombre"
);
$consulta->bind_param('iss', $usuarioId, $patron, $patron);
$consulta->execute();
$clientes = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();
$conexion->close();

$titulo = 'Clientes';
$activa = 'clientes.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo">Clientes</h1>
            <p class="subtitulo">Las personas que se atienden en la estética.</p>
        </div>
        <a class="boton boton--primario" href="cliente_form.php">Nuevo cliente</a>
    </div>

    <form class="buscador buscador--simple tarjeta" method="get" action="clientes.php" role="search">
        <div class="campo buscador__texto">
            <label class="campo__etiqueta" for="q">Buscar cliente</label>
            <input class="campo__control" type="search" id="q" name="q" maxlength="100"
                   value="<?= e($q) ?>" placeholder="Nombre o teléfono">
        </div>
        <div class="buscador__acciones">
            <button class="boton boton--primario" type="submit">Buscar</button>
            <?php if ($q !== ''): ?><a class="boton boton--secundario" href="clientes.php">Limpiar</a><?php endif; ?>
        </div>
    </form>

    <?php mostrar_aviso(); ?>

    <?php if (!$clientes && $q !== ''): ?>
        <div class="vacio tarjeta">
            <p>Sin resultados para "<?= e($q) ?>".</p>
        </div>
    <?php elseif (!$clientes): ?>
        <div class="vacio tarjeta">
            <p>Aún no tienes clientes registrados. Agrega el primero para poder agendarle una cita.</p>
        </div>
    <?php else: ?>
        <ul class="lista-filas">
            <?php foreach ($clientes as $cl): ?>
                <li class="fila tarjeta">
                    <div class="fila__principal">
                        <h2 class="fila__titulo"><?= e($cl['nombre']) ?></h2>
                        <p class="fila__meta">
                            <?= $cl['telefono'] !== null ? e($cl['telefono']) : 'Sin teléfono' ?>
                            <?= $cl['correo'] !== null ? ' · ' . e($cl['correo']) : '' ?>
                            · <?= (int) $cl['citas'] ?> cita<?= $cl['citas'] == 1 ? '' : 's' ?>
                        </p>
                        <?php if ($cl['notas'] !== null): ?>
                            <p class="fila__nota"><?= e($cl['notas']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="fila__acciones">
                        <a class="boton boton--secundario boton--chico" href="cliente_form.php?id=<?= (int) $cl['id'] ?>"
                           aria-label="Editar a <?= e($cl['nombre']) ?>">Editar</a>
                        <a class="boton boton--peligro boton--chico" href="cliente_borrar.php?id=<?= (int) $cl['id'] ?>"
                           aria-label="Borrar a <?= e($cl['nombre']) ?>">Borrar</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
