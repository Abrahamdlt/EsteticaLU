<?php
// =========================================
// Estética LU · Inicio (Fase 3: esqueleto publicado)
// =========================================
// Comprueba que PHP se conecta a MySQL y cuenta las tablas de la base.
// En la iteración 1 esta página se convierte en la agenda del día.

require __DIR__ . '/conexion.php';          // $conexion (si falla, conexion.php corta con "Error de conexión")

// DATABASE() = la base a la que está conectado conexion.php (estetica_lu en local, la de DomCloud en línea).
// No lleva datos del usuario, así que no necesita consulta preparada.
$resultado = $conexion->query(
    "SELECT TABLE_NAME AS tabla
       FROM information_schema.TABLES
      WHERE TABLE_SCHEMA = DATABASE()
      ORDER BY TABLE_NAME"
);
$tablas = array_column($resultado->fetch_all(MYSQLI_ASSOC), 'tabla');
$base   = $conexion->query('SELECT DATABASE()')->fetch_row()[0];
$conexion->close();

$titulo = 'Inicio';
$activa = 'index.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <section class="bienvenida">
        <h1 class="titulo">Agenda de citas sin empalmes</h1>
        <p class="subtitulo">Servicios, clientes y citas de Estética LU en un solo lugar.</p>
    </section>

    <section class="tarjeta" aria-labelledby="estado-titulo">
        <h2 id="estado-titulo" class="tarjeta__titulo">Estado del sistema</h2>

        <p class="mensaje mensaje--exito" role="status">
            <strong>Conexión correcta.</strong>
            La base <code><?= e($base) ?></code> tiene <?= count($tablas) ?> tabla<?= count($tablas) === 1 ? '' : 's' ?>.
        </p>

        <?php if ($tablas): ?>
            <ul class="lista-tablas">
                <?php foreach ($tablas as $tabla): ?>
                    <li class="insignia"><?= e($tabla) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="mensaje mensaje--aviso">La base está vacía: ejecuta <code>db.sql</code> para crear las tablas.</p>
        <?php endif; ?>
    </section>
<?php require __DIR__ . '/partes/pie.php'; ?>
