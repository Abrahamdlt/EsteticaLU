<?php
// =========================================
// Estética LU · Nuevo / editar cliente (H4)
// =========================================
//   cliente_form.php        → nuevo
//   cliente_form.php?id=5   → editar (solo si el cliente es mío)
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';

$id = id_de($_GET) ?? id_de($_POST);
$valores = ['nombre' => '', 'telefono' => '', 'correo' => '', 'notas' => ''];
$errores = [];

if ($id !== null) {
    $consulta = $conexion->prepare('SELECT nombre, telefono, correo, notas FROM clientes WHERE id = ? AND usuario_id = ?');
    $consulta->bind_param('ii', $id, $usuarioId);
    $consulta->execute();
    $cliente = $consulta->get_result()->fetch_assoc();
    $consulta->close();
    if (!$cliente) {
        avisar('error', 'Cliente no encontrado.');
        ir_a('clientes.php');
    }
    $valores = array_map(fn($v) => (string) $v, $cliente);   // NULL → '' para el formulario
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($valores) as $campo) {
        $valores[$campo] = texto($_POST, $campo);
    }

    if ($valores['nombre'] === '') {
        $errores['nombre'] = 'Escribe el nombre del cliente.';
    } elseif (mb_strlen($valores['nombre']) > 100) {
        $errores['nombre'] = 'El nombre admite hasta 100 caracteres.';
    }
    // Opcional; si se escribe: dígitos, espacios, +, ( ) y guiones (de 7 a 20)
    if ($valores['telefono'] !== '' && !preg_match('/^[0-9 +()\-]{7,20}$/', $valores['telefono'])) {
        $errores['telefono'] = 'Escribe un teléfono válido (solo números, espacios o guiones).';
    }
    if ($valores['correo'] !== '' && (mb_strlen($valores['correo']) > 150 || !filter_var($valores['correo'], FILTER_VALIDATE_EMAIL))) {
        $errores['correo'] = 'Escribe un correo válido, como ana@ejemplo.com.';
    }
    if (mb_strlen($valores['notas']) > 255) {
        $errores['notas'] = 'Las notas admiten hasta 255 caracteres.';
    }

    if (!$errores) {
        $telefono = o_null($valores['telefono']);
        $correo   = o_null($valores['correo']);
        $notas    = o_null($valores['notas']);
        if ($id === null) {
            $consulta = $conexion->prepare('INSERT INTO clientes (usuario_id, nombre, telefono, correo, notas) VALUES (?, ?, ?, ?, ?)');
            $consulta->bind_param('issss', $usuarioId, $valores['nombre'], $telefono, $correo, $notas);
        } else {
            $consulta = $conexion->prepare('UPDATE clientes SET nombre = ?, telefono = ?, correo = ?, notas = ? WHERE id = ? AND usuario_id = ?');
            $consulta->bind_param('ssssii', $valores['nombre'], $telefono, $correo, $notas, $id, $usuarioId);
        }
        $consulta->execute();
        $consulta->close();
        avisar('exito', $id === null ? 'Cliente agregado.' : 'Cliente actualizado.');
        ir_a('clientes.php');
    }
}
$conexion->close();

$titulo = $id === null ? 'Nuevo cliente' : 'Editar cliente';
$activa = 'clientes.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <h1 class="titulo"><?= e($titulo) ?></h1>
    <p class="subtitulo"><a href="clientes.php">← Volver a clientes</a></p>

    <form class="formulario tarjeta" method="post" action="cliente_form.php" novalidate>
        <?php if ($errores): ?>
            <p class="mensaje mensaje--error" role="alert">Revisa los campos marcados.</p>
        <?php endif; ?>
        <?php if ($id !== null): ?>
            <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>

        <div class="campo">
            <label class="campo__etiqueta" for="nombre">Nombre</label>
            <input class="campo__control" type="text" id="nombre" name="nombre" maxlength="100" required autocomplete="off"
                   value="<?= e($valores['nombre']) ?>"<?= aria_error($errores, 'nombre') ?>>
            <?= error_de($errores, 'nombre') ?>
        </div>

        <div class="campos-dobles">
            <div class="campo">
                <label class="campo__etiqueta" for="telefono">Teléfono <span class="campo__opcional">(opcional)</span></label>
                <input class="campo__control" type="tel" id="telefono" name="telefono" maxlength="20" autocomplete="off"
                       value="<?= e($valores['telefono']) ?>" placeholder="33 1234 5678"<?= aria_error($errores, 'telefono') ?>>
                <?= error_de($errores, 'telefono') ?>
            </div>
            <div class="campo">
                <label class="campo__etiqueta" for="correo">Correo <span class="campo__opcional">(opcional)</span></label>
                <input class="campo__control" type="email" id="correo" name="correo" maxlength="150" autocomplete="off"
                       value="<?= e($valores['correo']) ?>"<?= aria_error($errores, 'correo') ?>>
                <?= error_de($errores, 'correo') ?>
            </div>
        </div>

        <div class="campo">
            <label class="campo__etiqueta" for="notas">Notas <span class="campo__opcional">(opcional)</span></label>
            <textarea class="campo__control" id="notas" name="notas" maxlength="255" rows="3"
                      placeholder="Alergias, preferencias…"<?= aria_error($errores, 'notas') ?>><?= e($valores['notas']) ?></textarea>
            <?= error_de($errores, 'notas') ?>
        </div>

        <div class="formulario__acciones">
            <button class="boton boton--primario" type="submit">Guardar</button>
            <a class="boton boton--secundario" href="clientes.php">Cancelar</a>
        </div>
    </form>
<?php require __DIR__ . '/partes/pie.php'; ?>
