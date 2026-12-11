<?php
// =========================================
// Estética LU · Búsqueda de citas (H9) — la usan citas.php y api.php
// =========================================
// Una sola consulta para las dos: citas.php la pinta como HTML y api.php la entrega como JSON.
//   q       texto: nombre del cliente o del servicio
//   estado  pendiente | atendida | cancelada ('' = todos)
//   desde   fecha mínima  (YYYY-MM-DD, '' = sin límite)
//   hasta   fecha máxima  (YYYY-MM-DD, '' = sin límite)

// Lee los filtros de $_GET y descarta lo que no sea válido (lista blanca y formato de fecha).
function leer_filtros(array $entrada): array
{
    $f = [
        'q'      => mb_substr(texto($entrada, 'q'), 0, 100),
        'estado' => texto($entrada, 'estado'),
        'desde'  => texto($entrada, 'desde'),
        'hasta'  => texto($entrada, 'hasta'),
    ];
    if (!array_key_exists($f['estado'], ESTADOS)) {
        $f['estado'] = '';
    }
    foreach (['desde', 'hasta'] as $campo) {
        if (!es_fecha($f[$campo])) {
            $f[$campo] = '';
        }
    }
    // Si las escribieron al revés, se acomodan
    if ($f['desde'] !== '' && $f['hasta'] !== '' && $f['desde'] > $f['hasta']) {
        [$f['desde'], $f['hasta']] = [$f['hasta'], $f['desde']];
    }
    return $f;
}

// ¿Hay algún filtro puesto? Sirve para distinguir "sin resultados" de "sin datos".
function hay_filtros(array $f): bool
{
    return $f['q'] !== '' || $f['estado'] !== '' || $f['desde'] !== '' || $f['hasta'] !== '';
}

// Mis citas que cumplen los filtros. El WHERE se arma por partes: "solo mis citas" va SIEMPRE
// y cada filtro agrega su condición con su "?" (consulta preparada: el texto nunca toca el SQL).
function buscar_citas(mysqli $conexion, int $usuarioId, array $f): array
{
    $condiciones = ['c.usuario_id = ?'];
    $tipos = 'i';
    $valores = [$usuarioId];

    if ($f['q'] !== '') {
        // % y _ escritos por la persona se buscan como letras, no como comodines de LIKE
        $patron = '%' . addcslashes($f['q'], '%_\\') . '%';
        $condiciones[] = '(cl.nombre LIKE ? OR s.nombre LIKE ?)';
        $tipos .= 'ss';
        array_push($valores, $patron, $patron);
    }
    if ($f['estado'] !== '') {
        $condiciones[] = 'c.estado = ?';
        $tipos .= 's';
        $valores[] = $f['estado'];
    }
    if ($f['desde'] !== '') {
        $condiciones[] = 'c.fecha >= ?';
        $tipos .= 's';
        $valores[] = $f['desde'];
    }
    if ($f['hasta'] !== '') {
        $condiciones[] = 'c.fecha <= ?';
        $tipos .= 's';
        $valores[] = $f['hasta'];
    }

    $consulta = $conexion->prepare(
        "SELECT c.id, c.fecha, c.hora_inicio, c.hora_fin, c.precio, c.estado, c.notas,
                cl.nombre AS cliente, cl.telefono, s.nombre AS servicio
           FROM citas c
           JOIN clientes  cl ON cl.id = c.cliente_id
           JOIN servicios s  ON s.id  = c.servicio_id
          WHERE " . implode(' AND ', $condiciones) . "
          ORDER BY c.fecha DESC, c.hora_inicio"
    );
    $consulta->bind_param($tipos, ...$valores);   // "..." reparte el arreglo: un valor por cada "?"
    $consulta->execute();
    $citas = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    $consulta->close();
    return $citas;
}
