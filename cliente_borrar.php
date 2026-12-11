<?php
// =========================================
// Estética LU · Borrar cliente (H4)
// =========================================
//   GET  cliente_borrar.php?id=5   → pregunta "¿Seguro?"
//   POST (id)                      → borra y regresa a la lista
// Un cliente con citas NO se borra (llave foránea RESTRICT): se conserva su historial.
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/ayudas.php';
require __DIR__ . '/partes/validacion.php';

$id = $_SERVER['REQUEST_METHOD'] === 'POST' ? id_de($_POST) : id_de($_GET);

$consulta = $conexion->prepare(
    'SELECT cl.nombre, cl.telefono,
            (SELECT COUNT(*) FROM citas c WHERE c.cliente_id = cl.id) AS citas
       FROM clientes cl
      WHERE cl.id = ? AND cl.usuario_id = ?'
);
$consulta->bind_param('ii', $id, $usuarioId);
$consulta->execute();
$cliente = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$cliente) {
    avisar('error', 'Cliente no encontrado.');
    ir_a('clientes.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $consulta = $conexion->prepare('DELETE FROM clientes WHERE id = ? AND usuario_id = ?');
        $consulta->bind_param('ii', $id, $usuarioId);
        $consulta->execute();
        $consulta->close();
        avisar('exito', 'Cliente borrado.');
    } catch (mysqli_sql_exception $ex) {
        if ($ex->getCode() !== 1451) {   // 1451 = tiene citas (llave foránea RESTRICT)
            throw $ex;
        }
        avisar('error', 'Este cliente tiene citas registradas y no se puede borrar.');
    }
    ir_a('clientes.php');
}
$conexion->close();

$titulo = 'Borrar cliente';
$activa = 'clientes.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <h1 class="titulo">Borrar cliente</h1>
    <p class="subtitulo"><a href="clientes.php">← Volver a clientes</a></p>

    <section class="tarjeta confirmacion">
        <h2 class="fila__titulo"><?= e($cliente['nombre']) ?></h2>
        <p class="fila__meta"><?= $cliente['telefono'] !== null ? e($cliente['telefono']) : 'Sin teléfono' ?></p>

        <?php if ($cliente['citas'] > 0): ?>
            <p class="mensaje mensaje--aviso">
                Este cliente tiene <?= (int) $cliente['citas'] ?> cita<?= $cliente['citas'] == 1 ? '' : 's' ?> registrada<?= $cliente['citas'] == 1 ? '' : 's' ?>,
                así que no se puede borrar: su historial se conserva.
            </p>
            <a class="boton boton--secundario" href="clientes.php">Volver</a>
        <?php else: ?>
            <p>¿Seguro que quieres borrar a este cliente? No se puede deshacer.</p>
            <form class="formulario__acciones" method="post" action="cliente_borrar.php">
                <input type="hidden" name="id" value="<?= $id ?>">
                <button class="boton boton--peligro" type="submit">Sí, borrar</button>
                <a class="boton boton--secundario" href="clientes.php">No, volver</a>
            </form>
        <?php endif; ?>
    </section>
<?php require __DIR__ . '/partes/pie.php'; ?>
