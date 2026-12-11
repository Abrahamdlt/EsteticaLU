<?php
// =========================================
// Estética LU · Iniciar sesión (H1)
// =========================================
require __DIR__ . '/partes/arranque.php';
require __DIR__ . '/partes/validacion.php';

if (isset($_SESSION['uid'])) {
    ir_a('index.php');
}

$correo = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = mb_strtolower(texto($_POST, 'correo'));
    $contrasena = is_string($_POST['contrasena'] ?? null) ? $_POST['contrasena'] : '';

    require __DIR__ . '/conexion.php';
    $consulta = $conexion->prepare('SELECT id, nombre, contrasena FROM usuarios WHERE correo = ?');
    $consulta->bind_param('s', $correo);
    $consulta->execute();
    $usuario = $consulta->get_result()->fetch_assoc();
    $consulta->close();
    $conexion->close();

    // password_verify compara la contraseña escrita con el hash guardado.
    // El mismo mensaje si el correo no existe o si la contraseña está mal:
    // así nadie puede averiguar qué correos tienen cuenta.
    if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
        session_regenerate_id(true);   // id de sesión nuevo: el anterior (si alguien lo conocía) ya no sirve
        $_SESSION['uid'] = (int) $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        ir_a('index.php');
    }
    $error = 'Correo o contraseña incorrectos.';
}

$titulo = 'Iniciar sesión';
require __DIR__ . '/partes/cabecera.php';
?>
    <section class="acceso">
        <h1 class="titulo">Iniciar sesión</h1>
        <p class="subtitulo">Entra a la agenda de Estética LU.</p>

        <form class="formulario tarjeta" method="post" action="login.php" novalidate>
            <?php mostrar_aviso(); ?>
            <?php if ($error): ?>
                <p class="mensaje mensaje--error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>

            <div class="campo">
                <label class="campo__etiqueta" for="correo">Correo</label>
                <input class="campo__control" type="email" id="correo" name="correo" maxlength="150" required autocomplete="email"
                       value="<?= e($correo) ?>">
            </div>
            <div class="campo">
                <label class="campo__etiqueta" for="contrasena">Contraseña</label>
                <input class="campo__control" type="password" id="contrasena" name="contrasena" required autocomplete="current-password">
            </div>

            <div class="formulario__acciones">
                <button class="boton boton--primario" type="submit">Entrar</button>
            </div>
            <p class="acceso__cambio">¿No tienes cuenta? <a href="registro.php">Crea una</a></p>
        </form>
    </section>
<?php require __DIR__ . '/partes/pie.php'; ?>
