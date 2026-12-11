<?php
// =========================================
// Estética LU · Crear cuenta (H1)
// =========================================
// Guarda la contraseña con password_hash (nunca en texto) y deja la sesión iniciada.
require __DIR__ . '/partes/arranque.php';
require __DIR__ . '/partes/validacion.php';

if (isset($_SESSION['uid'])) {    // ya tiene sesión: directo a su agenda
    ir_a('index.php');
}

$valores = ['nombre' => '', 'correo' => ''];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['nombre'] = texto($_POST, 'nombre');
    $valores['correo'] = mb_strtolower(texto($_POST, 'correo'));
    // La contraseña NO se recorta: un espacio al final también es parte de ella
    $contrasena   = is_string($_POST['contrasena'] ?? null) ? $_POST['contrasena'] : '';
    $confirmacion = is_string($_POST['confirmacion'] ?? null) ? $_POST['confirmacion'] : '';

    if ($valores['nombre'] === '') {
        $errores['nombre'] = 'Escribe tu nombre.';
    } elseif (mb_strlen($valores['nombre']) > 100) {
        $errores['nombre'] = 'El nombre admite hasta 100 caracteres.';
    }
    if (mb_strlen($valores['correo']) > 150 || !filter_var($valores['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = 'Escribe un correo válido, como lucia@ejemplo.com.';
    }
    // password_hash (bcrypt) solo usa los primeros 72 bytes: más largo se rechaza
    if (mb_strlen($contrasena) < 8) {
        $errores['contrasena'] = 'La contraseña necesita al menos 8 caracteres.';
    } elseif (strlen($contrasena) > 72) {
        $errores['contrasena'] = 'La contraseña admite hasta 72 caracteres.';
    }
    if (!isset($errores['contrasena']) && $contrasena !== $confirmacion) {
        $errores['confirmacion'] = 'Las contraseñas no coinciden.';
    }

    if (!$errores) {
        require __DIR__ . '/conexion.php';
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        try {
            $consulta = $conexion->prepare('INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)');
            $consulta->bind_param('sss', $valores['nombre'], $valores['correo'], $hash);
            $consulta->execute();
            $nuevoId = $consulta->insert_id;
            $consulta->close();
            $conexion->close();

            session_regenerate_id(true);   // id de sesión nuevo al iniciar sesión (evita robo de sesión)
            $_SESSION['uid'] = $nuevoId;
            $_SESSION['nombre'] = $valores['nombre'];
            avisar('exito', 'Cuenta creada. Empieza agregando tus servicios.');
            ir_a('servicios.php');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) {   // 1062 = el correo ya existe (UNIQUE)
                throw $ex;
            }
            $errores['correo'] = 'Ese correo ya tiene una cuenta. ¿Quieres iniciar sesión?';
        }
    }
}

$titulo = 'Crear cuenta';
require __DIR__ . '/partes/cabecera.php';
?>
    <section class="acceso">
        <h1 class="titulo">Crear cuenta</h1>
        <p class="subtitulo">Para llevar la agenda de tu estética.</p>

        <form class="formulario tarjeta" method="post" action="registro.php" novalidate>
            <?php if ($errores): ?>
                <p class="mensaje mensaje--error" role="alert">Revisa los campos marcados.</p>
            <?php endif; ?>

            <div class="campo">
                <label class="campo__etiqueta" for="nombre">Nombre</label>
                <input class="campo__control" type="text" id="nombre" name="nombre" maxlength="100" required autocomplete="name"
                       value="<?= e($valores['nombre']) ?>"<?= aria_error($errores, 'nombre') ?>>
                <?= error_de($errores, 'nombre') ?>
            </div>
            <div class="campo">
                <label class="campo__etiqueta" for="correo">Correo</label>
                <input class="campo__control" type="email" id="correo" name="correo" maxlength="150" required autocomplete="email"
                       value="<?= e($valores['correo']) ?>"<?= aria_error($errores, 'correo') ?>>
                <?= error_de($errores, 'correo') ?>
            </div>
            <div class="campo">
                <label class="campo__etiqueta" for="contrasena">Contraseña</label>
                <input class="campo__control" type="password" id="contrasena" name="contrasena" minlength="8" maxlength="72" required
                       autocomplete="new-password"<?= aria_error($errores, 'contrasena') ?>>
                <p class="campo__ayuda">Mínimo 8 caracteres.</p>
                <?= error_de($errores, 'contrasena') ?>
            </div>
            <div class="campo">
                <label class="campo__etiqueta" for="confirmacion">Repite la contraseña</label>
                <input class="campo__control" type="password" id="confirmacion" name="confirmacion" maxlength="72" required
                       autocomplete="new-password"<?= aria_error($errores, 'confirmacion') ?>>
                <?= error_de($errores, 'confirmacion') ?>
            </div>

            <div class="formulario__acciones">
                <button class="boton boton--primario" type="submit">Crear cuenta</button>
            </div>
            <p class="acceso__cambio">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
        </form>
    </section>
<?php require __DIR__ . '/partes/pie.php'; ?>
