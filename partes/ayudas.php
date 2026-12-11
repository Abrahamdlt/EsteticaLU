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
