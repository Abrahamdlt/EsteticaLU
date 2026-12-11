<?php
// =========================================
// Estética LU · Semana con huecos libres (Reto)
// =========================================
//   semana.php                    → esta semana (lunes a domingo)
//   semana.php?fecha=2026-12-15   → la semana que contiene ese día
// Para cada día: sus citas y los huecos libres entre 10:00 y 20:00 (calculados en PHP,
// partes/citas.php → huecos_libres). Cada hueco lleva a agendar con fecha y hora ya llenas.
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';
require __DIR__ . '/partes/validacion.php';
require __DIR__ . '/partes/citas.php';

$fecha = es_fecha(texto($_GET, 'fecha')) ? texto($_GET, 'fecha') : date('Y-m-d');
$lunes = new DateTime($fecha);
$lunes->modify('-' . ((int) $lunes->format('N') - 1) . ' days');   // N: 1 = lunes … 7 = domingo
$domingo = (clone $lunes)->modify('+6 days');
$hoy = date('Y-m-d');
$ahora = date('H:i');

// Todas las citas no canceladas de la semana, en una sola consulta
$desde = $lunes->format('Y-m-d');
$hasta = $domingo->format('Y-m-d');
$consulta = $conexion->prepare(
    "SELECT c.id, c.fecha, c.hora_inicio, c.hora_fin, c.estado, cl.nombre AS cliente, s.nombre AS servicio
       FROM citas c
       JOIN clientes  cl ON cl.id = c.cliente_id
       JOIN servicios s  ON s.id  = c.servicio_id
      WHERE c.usuario_id = ? AND c.fecha BETWEEN ? AND ? AND c.estado <> 'cancelada'
      ORDER BY c.fecha, c.hora_inicio"
);
$consulta->bind_param('iss', $usuarioId, $desde, $hasta);
$consulta->execute();
$porDia = [];
foreach ($consulta->get_result()->fetch_all(MYSQLI_ASSOC) as $c) {
    $porDia[$c['fecha']][] = $c;
}
$consulta->close();
$conexion->close();

// Los 7 días con sus citas y sus huecos
$dias = [];
for ($d = clone $lunes; $d <= $domingo; $d->modify('+1 day')) {
    $f = $d->format('Y-m-d');
    $citas = $porDia[$f] ?? [];
    $huecos = huecos_libres($citas);
    if ($f === $hoy) {
        // Hoy, los huecos que ya pasaron no se ofrecen (se recorta el que está en curso)
        $huecos = array_values(array_filter(array_map(function ($h) use ($ahora) {
            if ($h['fin'] <= $ahora) return null;
            if ($h['inicio'] < $ahora) {
                $inicio = a_minutos($ahora);
                $inicio += (5 - $inicio % 5) % 5;            // redondea a múltiplo de 5 minutos
                $h['inicio'] = a_hora($inicio);
                $h['minutos'] = a_minutos($h['fin']) - $inicio;
            }
            return $h['minutos'] >= HUECO_MINIMO ? $h : null;
        }, $huecos)));
    }
    $dias[] = ['fecha' => $f, 'citas' => $citas, 'huecos' => $f < $hoy ? [] : $huecos, 'pasado' => $f < $hoy];
}

$anterior  = (clone $lunes)->modify('-7 days')->format('Y-m-d');
$siguiente = (clone $lunes)->modify('+7 days')->format('Y-m-d');
$rango = $lunes->format('j') . ' de ' . MESES[(int) $lunes->format('n') - 1]
       . ' al ' . $domingo->format('j') . ' de ' . MESES[(int) $domingo->format('n') - 1] . ' de ' . $domingo->format('Y');

$titulo = 'Semana';
$activa = 'semana.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo">Semana</h1>
            <p class="subtitulo">Del <?= e($rango) ?></p>
        </div>
    </div>

    <!-- Mejora de la prueba con usuario (Fase 5): la página no explicaba qué era cada cosa -->
    <section class="tarjeta semana__ayuda" aria-label="Cómo leer la semana">
        <p>Aquí ves la semana completa para encontrar <strong>a qué hora cabe una cita nueva</strong>
           (por ejemplo, cuando alguien llama por teléfono).</p>
        <ul class="semana__leyenda">
            <li><span class="muestra muestra--cita" aria-hidden="true"></span> <span><strong>Cita ocupada</strong>: ya hay alguien a esa hora.</span></li>
            <li><span class="muestra muestra--libre" aria-hidden="true"></span> <span><strong>Horario libre</strong>: tócalo para agendar a esa hora.</span></li>
        </ul>
        <p class="campo__ayuda">Se muestran los horarios libres de <?= HORA_APERTURA ?> a <?= HORA_CIERRE ?> de al menos <?= HUECO_MINIMO ?> minutos. Toca el nombre del día para ver su agenda.</p>
    </section>

    <nav class="agenda-nav" aria-label="Cambiar de semana">
        <a class="boton boton--secundario boton--chico" href="semana.php?fecha=<?= e($anterior) ?>">← Semana anterior</a>
        <?php if ($hoy < $desde || $hoy > $hasta): ?>
            <a class="boton boton--secundario boton--chico" href="semana.php">Esta semana</a>
        <?php endif; ?>
        <a class="boton boton--secundario boton--chico" href="semana.php?fecha=<?= e($siguiente) ?>">Semana siguiente →</a>
    </nav>

    <div class="semana">
        <?php foreach ($dias as $dia): ?>
            <section class="dia tarjeta<?= $dia['fecha'] === $hoy ? ' dia--hoy' : '' ?><?= $dia['pasado'] ? ' dia--pasado' : '' ?>"
                     aria-labelledby="dia-<?= e($dia['fecha']) ?>">
                <h2 class="dia__titulo" id="dia-<?= e($dia['fecha']) ?>">
                    <a href="index.php?fecha=<?= e($dia['fecha']) ?>">
                        <?= e(ucfirst(DIAS[(int) (new DateTime($dia['fecha']))->format('w')])) ?>
                        <span class="dia__numero"><?= (int) substr($dia['fecha'], 8, 2) ?></span>
                    </a>
                    <?php if ($dia['fecha'] === $hoy): ?><span class="insignia">Hoy</span><?php endif; ?>
                </h2>

                <p class="dia__subtitulo">Citas ocupadas</p>
                <?php if ($dia['citas']): ?>
                    <ul class="dia__lista">
                        <?php foreach ($dia['citas'] as $c): ?>
                            <li class="dia__cita">
                                <span class="dia__hora"><?= e(hora($c['hora_inicio'])) ?>–<?= e(hora($c['hora_fin'])) ?></span>
                                <?= e($c['cliente']) ?> · <?= e($c['servicio']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="dia__nota">Ninguna.</p>
                <?php endif; ?>

                <?php if ($dia['pasado']): ?>
                    <p class="dia__nota">Este día ya pasó: no se puede agendar.</p>
                <?php else: ?>
                    <p class="dia__subtitulo">Horarios libres <span class="dia__pista">· toca uno para agendar</span></p>
                    <?php if ($dia['huecos']): ?>
                        <ul class="dia__huecos">
                            <?php foreach ($dia['huecos'] as $h): ?>
                                <li>
                                    <a class="hueco" href="cita_form.php?fecha=<?= e($dia['fecha']) ?>&amp;hora=<?= e($h['inicio']) ?>">
                                        <span><?= e($h['inicio']) ?>–<?= e($h['fin']) ?> <span class="hueco__duracion">(<?= e(duracion($h['minutos'])) ?>)</span></span>
                                        <span class="hueco__accion" aria-hidden="true">+ Agendar</span>
                                        <span class="visualmente-oculto">, agendar una cita a las <?= e($h['inicio']) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="dia__nota">Día lleno: no quedan horarios libres.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </div>
<?php require __DIR__ . '/partes/pie.php'; ?>
