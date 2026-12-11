<?php
// =========================================
// Estética LU · Citas con búsqueda y filtros (H6, H9)
// =========================================
//   citas.php                                         → todas mis citas
//   citas.php?q=ana&estado=pendiente&desde=…&hasta=…  → filtradas (GET: la búsqueda se puede guardar o compartir)
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require __DIR__ . '/partes/validacion.php';
require __DIR__ . '/partes/busqueda.php';

$filtros = leer_filtros($_GET);
$buscando = hay_filtros($filtros);
$citas = buscar_citas($conexion, $usuarioId, $filtros);
$conexion->close();

$n = count($citas);
$s = $n === 1 ? '' : 's';

$titulo = 'Citas';
$activa = 'citas.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo">Citas</h1>
            <p class="subtitulo">Busca por cliente o servicio y filtra por estado o fechas.</p>
        </div>
        <a class="boton boton--primario" href="cita_form.php">Nueva cita</a>
    </div>

    <form class="buscador tarjeta" method="get" action="citas.php" role="search">
        <div class="campo buscador__texto">
            <label class="campo__etiqueta" for="q">Buscar</label>
            <input class="campo__control" type="search" id="q" name="q" maxlength="100"
                   value="<?= e($filtros['q']) ?>" placeholder="Nombre del cliente o servicio">
        </div>
        <div class="campo">
            <label class="campo__etiqueta" for="estado">Estado</label>
            <select class="campo__control" id="estado" name="estado">
                <option value="">Todos</option>
                <?php foreach (ESTADOS as $valor => $texto): ?>
                    <option value="<?= $valor ?>"<?= $valor === $filtros['estado'] ? ' selected' : '' ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label class="campo__etiqueta" for="desde">Desde</label>
            <input class="campo__control" type="date" id="desde" name="desde" value="<?= e($filtros['desde']) ?>">
        </div>
        <div class="campo">
            <label class="campo__etiqueta" for="hasta">Hasta</label>
            <input class="campo__control" type="date" id="hasta" name="hasta" value="<?= e($filtros['hasta']) ?>">
        </div>
        <div class="buscador__acciones">
            <button class="boton boton--primario" type="submit">Buscar</button>
            <?php if ($buscando): ?>
                <a class="boton boton--secundario" href="citas.php">Limpiar</a>
            <?php endif; ?>
        </div>
    </form>

    <?php mostrar_aviso(); ?>

    <?php if (!$citas): ?>
        <div class="vacio tarjeta">
            <?php if ($buscando): ?>
                <p>Sin resultados para tu búsqueda.</p>
                <a class="boton boton--secundario" href="citas.php">Ver todas las citas</a>
            <?php else: ?>
                <p>Aún no tienes citas registradas.</p>
                <a class="boton boton--primario" href="cita_form.php">Agendar la primera</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p class="resumen-dia" role="status"><?= $n ?> cita<?= $s ?> <?= $buscando ? "encontrada$s" : "registrada$s" ?>.</p>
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
