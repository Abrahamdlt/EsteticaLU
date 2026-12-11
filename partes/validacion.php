<?php
// =========================================
// Estética LU · Validación en el servidor
// =========================================
// El navegador también valida (required, min, max), pero eso se puede saltar:
// lo que cuenta es lo que revisa PHP antes de guardar.

// Lee un campo como texto sin espacios de sobra ('' si no viene o no es texto).
function texto(array $entrada, string $campo): string
{
    $valor = $entrada[$campo] ?? '';
    return is_string($valor) ? trim(mb_scrub($valor, 'UTF-8')) : '';
}

// Lee un id: entero positivo o null.
function id_de(array $entrada, string $campo = 'id'): ?int
{
    $valor = texto($entrada, $campo);
    return ctype_digit($valor) && (int) $valor > 0 ? (int) $valor : null;
}

function es_fecha(string $valor): bool
{
    $fecha = DateTime::createFromFormat('!Y-m-d', $valor);
    return $fecha !== false && $fecha->format('Y-m-d') === $valor;
}

function es_hora(string $valor): bool
{
    return (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $valor);
}

// '' → null (los campos opcionales se guardan como NULL, no como texto vacío)
function o_null(string $valor): ?string
{
    return $valor === '' ? null : $valor;
}

// Clase CSS y mensaje de error de un campo (para no repetir el mismo if en cada input)
function error_de(array $errores, string $campo): string
{
    return isset($errores[$campo])
        ? '<p class="campo__error" id="error-' . e($campo) . '">' . e($errores[$campo]) . '</p>'
        : '';
}

function aria_error(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' aria-invalid="true" aria-describedby="error-' . e($campo) . '"' : '';
}
