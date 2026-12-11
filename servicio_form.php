<?php
// =========================================
// Estética LU · Nuevo / editar servicio (H3)
// =========================================
//   servicio_form.php         → nuevo
//   servicio_form.php?id=3    → editar (solo si el servicio es mío)
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';

$id = id_de($_GET) ?? id_de($_POST);
$valores = ['nombre' => '', 'duracion_min' => '45', 'precio' => ''];
$errores = [];

// Al editar: el servicio tiene que existir Y ser mío (si cambian el ?id= por uno ajeno, no lo encuentra)
if ($id !== null) {
    $consulta = $conexion->prepare('SELECT nombre, duracion_min, precio FROM servicios WHERE id = ? AND usuario_id = ?');
    $consulta->bind_param('ii', $id, $usuarioId);
    $consulta->execute();
    $servicio = $consulta->get_result()->fetch_assoc();
    $consulta->close();
    if (!$servicio) {
        avisar('error', 'Servicio no encontrado.');
        ir_a('servicios.php');
    }
    $valores = ['nombre' => $servicio['nombre'], 'duracion_min' => (string) $servicio['duracion_min'], 'precio' => $servicio['precio']];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = [
        'nombre'       => texto($_POST, 'nombre'),
        'duracion_min' => texto($_POST, 'duracion_min'),
        'precio'       => texto($_POST, 'precio'),
    ];

    if ($valores['nombre'] === '') {
        $errores['nombre'] = 'Escribe el nombre del servicio.';
    } elseif (mb_strlen($valores['nombre']) > 80) {
        $errores['nombre'] = 'El nombre admite hasta 80 caracteres.';
    }
    if (!ctype_digit($valores['duracion_min']) || (int) $valores['duracion_min'] < 10 || (int) $valores['duracion_min'] > 480) {
        $errores['duracion_min'] = 'La duración va de 10 a 480 minutos.';
    }
    // Hasta 6 enteros y 2 decimales: lo que cabe en DECIMAL(8,2)
    if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $valores['precio'])) {
        $errores['precio'] = 'Escribe el precio con números (por ejemplo 250 o 250.50).';
    }

    if (!$errores) {
        $duracion = (int) $valores['duracion_min'];
        try {
            if ($id === null) {
                $consulta = $conexion->prepare('INSERT INTO servicios (usuario_id, nombre, duracion_min, precio) VALUES (?, ?, ?, ?)');
                $consulta->bind_param('isis', $usuarioId, $valores['nombre'], $duracion, $valores['precio']);
            } else {
                $consulta = $conexion->prepare('UPDATE servicios SET nombre = ?, duracion_min = ?, precio = ? WHERE id = ? AND usuario_id = ?');
                $consulta->bind_param('sisii', $valores['nombre'], $duracion, $valores['precio'], $id, $usuarioId);
            }
            $consulta->execute();
            $consulta->close();
            avisar('exito', $id === null ? 'Servicio agregado.' : 'Servicio actualizado.');
            ir_a('servicios.php');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) {   // 1062 = valor repetido en una llave UNIQUE (usuario_id, nombre)
                throw $ex;
            }
            $errores['nombre'] = 'Ya tienes un servicio con ese nombre.';
        }
    }
}
$conexion->close();

$titulo = $id === null ? 'Nuevo servicio' : 'Editar servicio';
$activa = 'servicios.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <h1 class="titulo"><?= e($titulo) ?></h1>
    <p class="subtitulo"><a href="servicios.php">← Volver a servicios</a></p>

    <form class="formulario tarjeta" method="post" action="servicio_form.php" novalidate>
        <?php if ($errores): ?>
            <p class="mensaje mensaje--error" role="alert">Revisa los campos marcados.</p>
        <?php endif; ?>
        <?php if ($id !== null): ?>
            <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>

        <div class="campo">
            <label class="campo__etiqueta" for="nombre">Nombre</label>
            <input class="campo__control" type="text" id="nombre" name="nombre" maxlength="80" required
                   value="<?= e($valores['nombre']) ?>" placeholder="Corte dama"<?= aria_error($errores, 'nombre') ?>>
            <?= error_de($errores, 'nombre') ?>
        </div>

        <div class="campos-dobles">
            <div class="campo">
                <label class="campo__etiqueta" for="duracion_min">Duración (minutos)</label>
                <input class="campo__control" type="number" id="duracion_min" name="duracion_min" min="10" max="480" step="5" required
                       value="<?= e($valores['duracion_min']) ?>"<?= aria_error($errores, 'duracion_min') ?>>
                <?= error_de($errores, 'duracion_min') ?>
            </div>
            <div class="campo">
                <label class="campo__etiqueta" for="precio">Precio ($)</label>
                <input class="campo__control" type="number" id="precio" name="precio" min="0" max="999999.99" step="0.01" required
                       inputmode="decimal" value="<?= e($valores['precio']) ?>" placeholder="250"<?= aria_error($errores, 'precio') ?>>
                <?= error_de($errores, 'precio') ?>
            </div>
        </div>

        <div class="formulario__acciones">
            <button class="boton boton--primario" type="submit">Guardar</button>
            <a class="boton boton--secundario" href="servicios.php">Cancelar</a>
        </div>
    </form>
<?php require __DIR__ . '/partes/pie.php'; ?>
