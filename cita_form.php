<?php
// =========================================
// Estética LU · Agendar / editar cita (H5, H6)
// =========================================
//   cita_form.php                          → nueva
//   cita_form.php?fecha=2026-12-15         → nueva con la fecha ya puesta (desde la agenda)
//   cita_form.php?id=8                     → editar (solo si la cita es mía)
// La hora de fin la calcula PHP con la duración del servicio, y antes de guardar se revisa
// que no se empalme con otra cita (partes/citas.php).
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';
require __DIR__ . '/partes/citas.php';

$id = id_de($_GET) ?? id_de($_POST);
$fechaInicial = es_fecha(texto($_GET, 'fecha')) ? texto($_GET, 'fecha') : date('Y-m-d');
$horaInicial  = es_hora(texto($_GET, 'hora')) ? texto($_GET, 'hora') : '';
$valores = ['cliente_id' => '', 'servicio_id' => '', 'fecha' => $fechaInicial, 'hora_inicio' => $horaInicial, 'notas' => ''];
$errores = [];
$cita = null;

// Al editar: la cita tiene que ser mía
if ($id !== null) {
    $consulta = $conexion->prepare(
        'SELECT cliente_id, servicio_id, fecha, hora_inicio, precio, notas FROM citas WHERE id = ? AND usuario_id = ?'
    );
    $consulta->bind_param('ii', $id, $usuarioId);
    $consulta->execute();
    $cita = $consulta->get_result()->fetch_assoc();
    $consulta->close();
    if (!$cita) {
        avisar('error', 'Cita no encontrada.');
        ir_a('citas.php');
    }
    $valores = [
        'cliente_id'  => (string) $cita['cliente_id'],
        'servicio_id' => (string) $cita['servicio_id'],
        'fecha'       => $cita['fecha'],
        'hora_inicio' => hora($cita['hora_inicio']),
        'notas'       => (string) $cita['notas'],
    ];
}

// Listas para los <select>: mis clientes y mis servicios activos
// (al editar también aparece el servicio actual aunque ya esté desactivado)
$consulta = $conexion->prepare('SELECT id, nombre, telefono FROM clientes WHERE usuario_id = ? ORDER BY nombre');
$consulta->bind_param('i', $usuarioId);
$consulta->execute();
$clientes = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$servicioActual = $cita ? (int) $cita['servicio_id'] : 0;
$consulta = $conexion->prepare(
    'SELECT id, nombre, duracion_min, precio FROM servicios WHERE usuario_id = ? AND (activo = 1 OR id = ?) ORDER BY nombre'
);
$consulta->bind_param('ii', $usuarioId, $servicioActual);
$consulta->execute();
$servicios = array_column($consulta->get_result()->fetch_all(MYSQLI_ASSOC), null, 'id');   // indexados por id
$consulta->close();

$idsClientes = array_map('intval', array_column($clientes, 'id'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($valores) as $campo) {
        $valores[$campo] = texto($_POST, $campo);
    }
    $clienteId  = ctype_digit($valores['cliente_id']) ? (int) $valores['cliente_id'] : 0;
    $servicioId = ctype_digit($valores['servicio_id']) ? (int) $valores['servicio_id'] : 0;

    // El cliente y el servicio tienen que ser de MIS listas (si alguien cambia el value en el HTML, no pasa)
    if (!in_array($clienteId, $idsClientes, true)) {
        $errores['cliente_id'] = 'Elige un cliente de la lista.';
    }
    if (!isset($servicios[$servicioId])) {
        $errores['servicio_id'] = 'Elige un servicio de la lista.';
    }
    if (!es_fecha($valores['fecha'])) {
        $errores['fecha'] = 'Elige una fecha válida.';
    }
    if (!es_hora($valores['hora_inicio'])) {
        $errores['hora_inicio'] = 'Indica la hora de inicio.';
    }
    if (mb_strlen($valores['notas']) > 255) {
        $errores['notas'] = 'Las notas admiten hasta 255 caracteres.';
    }

    if (!$errores) {
        // Hora de fin = inicio + duración del servicio
        $servicio = $servicios[$servicioId];
        $inicio = DateTime::createFromFormat('!Y-m-d H:i', $valores['fecha'] . ' ' . $valores['hora_inicio']);
        $fin = (clone $inicio)->modify('+' . (int) $servicio['duracion_min'] . ' minutes');
        if ($fin->format('Y-m-d') !== $valores['fecha']) {
            $errores['hora_inicio'] = 'La cita terminaría después de medianoche; elige una hora más temprana.';
        } else {
            $horaInicio = $inicio->format('H:i:s');
            $horaFin    = $fin->format('H:i:s');

            $choque = buscar_empalme($conexion, $usuarioId, $valores['fecha'], $horaInicio, $horaFin, $id ?? 0);
            if ($choque) {
                $errores['hora_inicio'] = mensaje_empalme($choque);
            }
        }
    }

    if (!$errores) {
        // Precio del momento: al agendar se copia el del servicio. Al editar se respeta el que ya tenía,
        // salvo que se cambie de servicio.
        $precio = ($cita && (int) $cita['servicio_id'] === $servicioId) ? $cita['precio'] : $servicio['precio'];
        $notas = o_null($valores['notas']);

        if ($id === null) {
            $consulta = $conexion->prepare(
                'INSERT INTO citas (usuario_id, cliente_id, servicio_id, fecha, hora_inicio, hora_fin, precio, notas)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $consulta->bind_param('iiisssss', $usuarioId, $clienteId, $servicioId, $valores['fecha'], $horaInicio, $horaFin, $precio, $notas);
        } else {
            $consulta = $conexion->prepare(
                'UPDATE citas SET cliente_id = ?, servicio_id = ?, fecha = ?, hora_inicio = ?, hora_fin = ?, precio = ?, notas = ?
                  WHERE id = ? AND usuario_id = ?'
            );
            $consulta->bind_param('iisssssii', $clienteId, $servicioId, $valores['fecha'], $horaInicio, $horaFin, $precio, $notas, $id, $usuarioId);
        }
        $consulta->execute();
        $consulta->close();
        $conexion->close();
        avisar('exito', ($id === null ? 'Cita agendada' : 'Cita actualizada') . ': ' . hora($horaInicio) . ' a ' . hora($horaFin) . '.');
        ir_a('index.php?fecha=' . urlencode($valores['fecha']));
    }
}
$conexion->close();

$titulo = $id === null ? 'Nueva cita' : 'Editar cita';
$activa = 'citas.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <h1 class="titulo"><?= e($titulo) ?></h1>
    <p class="subtitulo"><a href="index.php?fecha=<?= e($valores['fecha']) ?>">← Volver a la agenda</a></p>

    <?php if (!$clientes || !$servicios): ?>
        <div class="tarjeta">
            <p class="mensaje mensaje--aviso">
                Para agendar necesitas al menos un cliente y un servicio activo.
            </p>
            <div class="formulario__acciones">
                <?php if (!$clientes): ?><a class="boton boton--primario" href="cliente_form.php">Agregar cliente</a><?php endif; ?>
                <?php if (!$servicios): ?><a class="boton boton--primario" href="servicio_form.php">Agregar servicio</a><?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <form class="formulario tarjeta" method="post" action="cita_form.php" novalidate>
            <?php if ($errores): ?>
                <p class="mensaje mensaje--error" role="alert">No se guardó la cita: revisa los campos marcados.</p>
            <?php endif; ?>
            <?php if ($id !== null): ?>
                <input type="hidden" name="id" value="<?= $id ?>">
            <?php endif; ?>

            <div class="campo">
                <label class="campo__etiqueta" for="cliente_id">Cliente</label>
                <select class="campo__control" id="cliente_id" name="cliente_id" required<?= aria_error($errores, 'cliente_id') ?>>
                    <option value="">Elige un cliente…</option>
                    <?php foreach ($clientes as $cl): ?>
                        <option value="<?= (int) $cl['id'] ?>"<?= (string) $cl['id'] === $valores['cliente_id'] ? ' selected' : '' ?>>
                            <?= e($cl['nombre']) ?><?= $cl['telefono'] !== null ? ' · ' . e($cl['telefono']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= error_de($errores, 'cliente_id') ?>
                <p class="campo__ayuda">¿Es nuevo? <a href="cliente_form.php">Agrégalo primero</a>.</p>
            </div>

            <div class="campo">
                <label class="campo__etiqueta" for="servicio_id">Servicio</label>
                <select class="campo__control" id="servicio_id" name="servicio_id" required<?= aria_error($errores, 'servicio_id') ?>>
                    <option value="">Elige un servicio…</option>
                    <?php foreach ($servicios as $s): ?>
                        <option value="<?= (int) $s['id'] ?>" data-duracion="<?= (int) $s['duracion_min'] ?>"
                            <?= (string) $s['id'] === $valores['servicio_id'] ? ' selected' : '' ?>>
                            <?= e($s['nombre']) ?> · <?= e(duracion((int) $s['duracion_min'])) ?> · <?= e(dinero($s['precio'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= error_de($errores, 'servicio_id') ?>
            </div>

            <div class="campos-dobles">
                <div class="campo">
                    <label class="campo__etiqueta" for="fecha">Fecha</label>
                    <input class="campo__control" type="date" id="fecha" name="fecha" required
                           value="<?= e($valores['fecha']) ?>"<?= aria_error($errores, 'fecha') ?>>
                    <?= error_de($errores, 'fecha') ?>
                </div>
                <div class="campo">
                    <label class="campo__etiqueta" for="hora_inicio">Hora de inicio</label>
                    <input class="campo__control" type="time" id="hora_inicio" name="hora_inicio" step="300" required
                           value="<?= e($valores['hora_inicio']) ?>"<?= aria_error($errores, 'hora_inicio') ?>>
                    <?= error_de($errores, 'hora_inicio') ?>
                </div>
            </div>
            <p class="campo__ayuda" id="hora-fin" aria-live="polite"></p>

            <div class="campo">
                <label class="campo__etiqueta" for="notas">Notas <span class="campo__opcional">(opcional)</span></label>
                <textarea class="campo__control" id="notas" name="notas" maxlength="255" rows="2"<?= aria_error($errores, 'notas') ?>><?= e($valores['notas']) ?></textarea>
                <?= error_de($errores, 'notas') ?>
            </div>

            <div class="formulario__acciones">
                <button class="boton boton--primario" type="submit"><?= $id === null ? 'Agendar' : 'Guardar cambios' ?></button>
                <a class="boton boton--secundario" href="index.php?fecha=<?= e($valores['fecha']) ?>">Cancelar</a>
            </div>
        </form>
        <script src="<?= e(recurso('js/cita_form.js')) ?>"></script>
    <?php endif; ?>
<?php require __DIR__ . '/partes/pie.php'; ?>
