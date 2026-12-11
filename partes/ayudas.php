<?php
// Funciones pequeñas que usan todas las páginas.

// Escapa un texto antes de imprimirlo en HTML (evita XSS).
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

// Ruta de un archivo de css/ o js/ con su fecha de cambio: el navegador baja la versión nueva al actualizarlo.
function recurso(string $ruta): string
{
    $archivo = __DIR__ . '/../' . $ruta;
    return is_file($archivo) ? $ruta . '?v=' . filemtime($archivo) : $ruta;
}

// ---------- Redirecciones y avisos ----------

// Manda a otra página con 303: después de un POST, el navegador pide la página nueva con GET
// (patrón PRG: al recargar no se reenvía el formulario).
function ir_a(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

// Guarda un aviso en la sesión para mostrarlo en la siguiente página (tipo: exito, error o aviso).
function avisar(string $tipo, string $texto): void
{
    $_SESSION['aviso'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Muestra el aviso guardado (si hay) y lo borra: se ve una sola vez.
function mostrar_aviso(): void
{
    if (empty($_SESSION['aviso'])) {
        return;
    }
    $aviso = $_SESSION['aviso'];
    unset($_SESSION['aviso']);
    $tipo = in_array($aviso['tipo'], ['exito', 'error', 'aviso'], true) ? $aviso['tipo'] : 'aviso';
    $rol  = $tipo === 'error' ? 'alert' : 'status';
    echo '<p class="mensaje mensaje--' . $tipo . '" role="' . $rol . '">' . e($aviso['texto']) . '</p>';
}

// Las acciones que cambian datos (borrar, cambiar estado) solo aceptan POST.
function solo_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido.');
    }
}

// ---------- Formatos para mostrar ----------

const DIAS  = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
const MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
               'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

// '2026-12-15' → 'martes 15 de diciembre de 2026'
function fecha_larga(string $fecha): string
{
    $d = new DateTime($fecha);
    return DIAS[(int) $d->format('w')] . ' ' . $d->format('j') . ' de ' . MESES[(int) $d->format('n') - 1] . ' de ' . $d->format('Y');
}

// '2026-12-15' → '15/12/2026'
function fecha_corta(string $fecha): string
{
    return (new DateTime($fecha))->format('d/m/Y');
}

// '10:30:00' → '10:30'
function hora(string $hora): string
{
    return substr($hora, 0, 5);
}

// 250 → '$250.00'
function dinero(string|float $monto): string
{
    return '$' . number_format((float) $monto, 2);
}

// 90 → '1 h 30 min'
function duracion(int $minutos): string
{
    $h = intdiv($minutos, 60);
    $m = $minutos % 60;
    return trim(($h ? "$h h " : '') . ($m ? "$m min" : ''));
}

const ESTADOS = ['pendiente' => 'Pendiente', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada'];
