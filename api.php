<?php
// =========================================
// Estética LU · API: mis citas en JSON (H11)
// =========================================
// index.php responde una PÁGINA para una persona; este archivo responde DATOS para otro programa
// (aquí, js/explorar.js). La consulta es la misma de citas.php (partes/busqueda.php).
//
//   api.php                              todas mis citas
//   api.php?q=ana                        las de clientes o servicios que dicen "ana"
//   api.php?estado=pendiente             solo pendientes
//   api.php?desde=2026-12-01&hasta=…     en ese rango de fechas
//
// Respuestas: 200 datos · 401 sin sesión · 405 método distinto de GET · 500 error de la base
require __DIR__ . '/partes/arranque.php';     // sesión, SIN la guardia (que redirige a login.php)

// 1 · Lo primero que sale: la etiqueta "esto es JSON"
header('Content-Type: application/json; charset=utf-8');

// Una sola salida para todas las respuestas: código + JSON + fin
function responder(int $codigo, array $datos): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

// 2 · Sin sesión no hay datos. 401 y no una redirección: quien pidió JSON recibiría el HTML del login.
if (!isset($_SESSION['uid'])) {
    responder(401, ['error' => 'Inicia sesión para consultar tus citas.']);
}
$usuarioId = (int) $_SESSION['uid'];

// Esta API solo consulta
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    responder(405, ['error' => 'Método no permitido. Usa GET.']);
}

// Si algo falla con la base, la respuesta sigue siendo JSON (nunca un Warning en medio)
set_exception_handler(function (Throwable $e): void {
    error_log('Estética LU API: ' . $e->getMessage());
    responder(500, ['error' => 'No se pudieron cargar las citas.']);
});

require __DIR__ . '/conexion.php';
require __DIR__ . '/partes/validacion.php';
require __DIR__ . '/partes/busqueda.php';

$filtros = leer_filtros($_GET);
$citas = buscar_citas($conexion, $usuarioId, $filtros);
$conexion->close();

// 3 · Tipos claros para quien consume: números como números y horas sin segundos
$citas = array_map(fn(array $c): array => [
    'id'          => (int) $c['id'],
    'fecha'       => $c['fecha'],
    'hora_inicio' => hora($c['hora_inicio']),
    'hora_fin'    => hora($c['hora_fin']),
    'cliente'     => $c['cliente'],
    'telefono'    => $c['telefono'],
    'servicio'    => $c['servicio'],
    'precio'      => (float) $c['precio'],
    'estado'      => $c['estado'],
    'notas'       => $c['notas'],
], $citas);

// 4 · Respuesta: contexto + el arreglo de citas
responder(200, [
    'usuario' => $_SESSION['nombre'] ?? '',
    'total'   => count($citas),
    'filtros' => $filtros,
    'citas'   => $citas,
]);
