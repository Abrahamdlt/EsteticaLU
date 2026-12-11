<?php
// =========================================
// Estética LU · Regla de empalmes (la usan cita_form.php y cita_estado.php)
// =========================================

// Busca una cita MÍA del mismo día, no cancelada, que se encime con [$inicio, $fin).
// Dos horarios se enciman si uno empieza antes de que el otro termine:
//     existente.inicio < nueva.fin  Y  existente.fin > nueva.inicio
// Por eso 10:45–11:30 sí cabe después de 10:00–10:45 (se tocan, pero no se enciman).
// $ignorar = id de la cita que se está editando (no choca consigo misma); 0 si es nueva.
// Devuelve la cita con la que choca, o null si el horario está libre.
function buscar_empalme(mysqli $conexion, int $usuarioId, string $fecha, string $inicio, string $fin, int $ignorar): ?array
{
    $consulta = $conexion->prepare(
        "SELECT c.hora_inicio, c.hora_fin, cl.nombre AS cliente, s.nombre AS servicio
           FROM citas c
           JOIN clientes  cl ON cl.id = c.cliente_id
           JOIN servicios s  ON s.id  = c.servicio_id
          WHERE c.usuario_id = ?
            AND c.fecha = ?
            AND c.estado <> 'cancelada'
            AND c.hora_inicio < ?
            AND c.hora_fin > ?
            AND c.id <> ?
          ORDER BY c.hora_inicio
          LIMIT 1"
    );
    $consulta->bind_param('isssi', $usuarioId, $fecha, $fin, $inicio, $ignorar);
    $consulta->execute();
    $choque = $consulta->get_result()->fetch_assoc();
    $consulta->close();
    return $choque ?: null;
}

// ---------- Reto: huecos libres (semana.php) ----------

const HORA_APERTURA = '10:00';
const HORA_CIERRE   = '20:00';
const HUECO_MINIMO  = 30;      // minutos: un hueco más corto no sirve para ningún servicio

// '10:30' o '10:30:00' → 630 (minutos desde medianoche)
function a_minutos(string $hora): int
{
    [$h, $m] = explode(':', $hora);
    return (int) $h * 60 + (int) $m;
}

// 630 → '10:30'
function a_hora(int $minutos): string
{
    return sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
}

// Huecos libres de un día entre la apertura y el cierre.
// $citas = las citas NO canceladas del día, ordenadas por hora_inicio.
// Se recorre el día con un "cursor": cada cita que empieza después del cursor deja un hueco antes;
// luego el cursor salta al final de esa cita. Lo que queda hasta el cierre es el último hueco.
// Devuelve [['inicio' => '10:00', 'fin' => '11:30', 'minutos' => 90], ...]
function huecos_libres(array $citas): array
{
    $huecos = [];
    $cursor = a_minutos(HORA_APERTURA);
    $cierre = a_minutos(HORA_CIERRE);

    foreach ($citas as $c) {
        $inicio = max(a_minutos($c['hora_inicio']), a_minutos(HORA_APERTURA));
        $fin    = a_minutos($c['hora_fin']);
        if ($inicio > $cursor) {
            $huecos[] = [$cursor, min($inicio, $cierre)];
        }
        $cursor = max($cursor, $fin);
    }
    if ($cursor < $cierre) {
        $huecos[] = [$cursor, $cierre];
    }

    $resultado = [];
    foreach ($huecos as [$i, $f]) {
        if ($f - $i >= HUECO_MINIMO) {
            $resultado[] = ['inicio' => a_hora($i), 'fin' => a_hora($f), 'minutos' => $f - $i];
        }
    }
    return $resultado;
}

// Texto del error de empalme: "Se empalma con la cita de Ana (Corte dama) de 10:00 a 10:45."
function mensaje_empalme(array $choque): string
{
    return 'Se empalma con la cita de ' . $choque['cliente'] . ' (' . $choque['servicio'] . ') de '
         . hora($choque['hora_inicio']) . ' a ' . hora($choque['hora_fin']) . '.';
}
