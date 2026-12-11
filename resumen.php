<?php
// =========================================
// Estética LU · Resumen del mes (H10)
// =========================================
//   resumen.php              → mes actual
//   resumen.php?mes=2026-12  → ese mes
// Cuántas citas atendidas y cuánto dinero dejó cada servicio: COUNT y SUM con GROUP BY.
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require __DIR__ . '/partes/validacion.php';

$mes = texto($_GET, 'mes');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) {
    $mes = date('Y-m');
}
$inicio = $mes . '-01';
$fin = (new DateTime($inicio))->format('Y-m-t');     // t = último día del mes
$anterior  = (new DateTime($inicio))->modify('-1 month')->format('Y-m');
$siguiente = (new DateTime($inicio))->modify('+1 month')->format('Y-m');
$nombreMes = ucfirst(MESES[(int) substr($mes, 5, 2) - 1]) . ' de ' . substr($mes, 0, 4);

// 1 · Por servicio: solo las citas ATENDIDAS cuentan como ingreso
$consulta = $conexion->prepare(
    "SELECT s.nombre AS servicio, COUNT(*) AS citas, SUM(c.precio) AS ingresos
       FROM citas c
       JOIN servicios s ON s.id = c.servicio_id
      WHERE c.usuario_id = ? AND c.estado = 'atendida' AND c.fecha BETWEEN ? AND ?
      GROUP BY s.id, s.nombre
      ORDER BY ingresos DESC, s.nombre"
);
$consulta->bind_param('iss', $usuarioId, $inicio, $fin);
$consulta->execute();
$porServicio = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

// 2 · Cuántas citas hubo de cada estado en el mes
$consulta = $conexion->prepare(
    'SELECT estado, COUNT(*) AS total FROM citas WHERE usuario_id = ? AND fecha BETWEEN ? AND ? GROUP BY estado'
);
$consulta->bind_param('iss', $usuarioId, $inicio, $fin);
$consulta->execute();
$porEstado = array_column($consulta->get_result()->fetch_all(MYSQLI_ASSOC), 'total', 'estado')
           + ['pendiente' => 0, 'atendida' => 0, 'cancelada' => 0];
$consulta->close();
$conexion->close();

$totalIngresos = array_sum(array_column($porServicio, 'ingresos'));
$mayor = $porServicio ? (float) $porServicio[0]['ingresos'] : 0;   // para el largo de las barras

$titulo = 'Resumen';
$activa = 'resumen.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo">Resumen del mes</h1>
            <p class="subtitulo"><?= e($nombreMes) ?></p>
        </div>
    </div>

    <nav class="agenda-nav" aria-label="Cambiar de mes">
        <a class="boton boton--secundario boton--chico" href="resumen.php?mes=<?= e($anterior) ?>">← Mes anterior</a>
        <form class="agenda-nav__fecha" method="get" action="resumen.php">
            <label class="visualmente-oculto" for="mes">Ir al mes</label>
            <input class="campo__control" type="month" id="mes" name="mes" value="<?= e($mes) ?>">
            <button class="boton boton--secundario boton--chico" type="submit">Ir</button>
        </form>
        <a class="boton boton--secundario boton--chico" href="resumen.php?mes=<?= e($siguiente) ?>">Mes siguiente →</a>
    </nav>

    <ul class="cifras">
        <li class="cifra tarjeta"><span class="cifra__valor"><?= e(dinero($totalIngresos)) ?></span><span class="cifra__texto">Ingresos (atendidas)</span></li>
        <li class="cifra tarjeta"><span class="cifra__valor"><?= (int) $porEstado['atendida'] ?></span><span class="cifra__texto">Citas atendidas</span></li>
        <li class="cifra tarjeta"><span class="cifra__valor"><?= (int) $porEstado['pendiente'] ?></span><span class="cifra__texto">Pendientes</span></li>
        <li class="cifra tarjeta"><span class="cifra__valor"><?= (int) $porEstado['cancelada'] ?></span><span class="cifra__texto">Canceladas</span></li>
    </ul>

    <section class="tarjeta" aria-labelledby="por-servicio">
        <h2 id="por-servicio" class="tarjeta__titulo">Ingresos por servicio</h2>
        <?php if (!$porServicio): ?>
            <p class="vacio">No hubo citas atendidas en <?= e(mb_strtolower($nombreMes)) ?>.</p>
        <?php else: ?>
            <div class="tabla-envoltura">
                <table class="tabla">
                    <thead>
                        <tr><th scope="col">Servicio</th><th scope="col" class="num">Citas</th><th scope="col" class="num">Ingresos</th><th scope="col"><span class="visualmente-oculto">Proporción</span></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($porServicio as $fila): ?>
                            <tr>
                                <th scope="row"><?= e($fila['servicio']) ?></th>
                                <td class="num"><?= (int) $fila['citas'] ?></td>
                                <td class="num"><?= e(dinero($fila['ingresos'])) ?></td>
                                <td class="tabla__barra" aria-hidden="true">
                                    <span style="width: <?= $mayor > 0 ? round((float) $fila['ingresos'] / $mayor * 100) : 0 ?>%"></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><th scope="row">Total</th><td class="num"><?= (int) $porEstado['atendida'] ?></td><td class="num"><?= e(dinero($totalIngresos)) ?></td><td></td></tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php require __DIR__ . '/partes/pie.php'; ?>
