<?php
// Cabecera común: <head>, logotipo y menú.
// Antes de incluirla, la página define:
//   $titulo  → texto de la pestaña y del <h1>
//   $activa  → archivo del menú que se marca como actual (p. ej. 'index.php')
require_once __DIR__ . '/ayudas.php';

// Menú de la guía de estilo. Una opción solo es enlace cuando su página ya existe:
// así el menú crece solo, iteración por iteración, sin enlaces rotos.
$menu = [
    'index.php'     => 'Agenda',
    'semana.php'    => 'Semana',
    'citas.php'     => 'Citas',
    'explorar.php'  => 'Explorar',
    'clientes.php'  => 'Clientes',
    'servicios.php' => 'Servicios',
    'resumen.php'   => 'Resumen',
];
$activa = $activa ?? '';
$conSesion = isset($_SESSION['uid']);   // en login y registro no hay menú
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · Estética LU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap">
    <link rel="stylesheet" href="<?= e(recurso('css/estilos.css')) ?>">
</head>
<body>
<a class="saltar" href="#contenido">Saltar al contenido</a>
<header class="cabecera">
    <div class="cabecera__interior">
        <a class="logo" href="index.php" aria-label="Estética LU, inicio">
            <span class="logo__texto">estética</span><span class="logo__punto">·</span><span class="logo__marca">LU</span>
        </a>
        <?php if ($conSesion): ?>
        <nav class="menu" aria-label="Principal">
            <ul class="menu__lista">
                <?php foreach ($menu as $archivo => $texto): ?>
                    <li>
                        <?php if (is_file(__DIR__ . '/../' . $archivo)): ?>
                            <a class="menu__enlace<?= $archivo === $activa ? ' menu__enlace--activo' : '' ?>"
                               href="<?= e($archivo) ?>"<?= $archivo === $activa ? ' aria-current="page"' : '' ?>><?= e($texto) ?></a>
                        <?php else: ?>
                            <span class="menu__enlace menu__enlace--pronto"><?= e($texto) ?><span class="visualmente-oculto"> (próximamente)</span></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <li>
                    <form class="en-linea" method="post" action="salir.php">
                        <button class="menu__enlace menu__salir" type="submit">
                            Salir<span class="visualmente-oculto"> (<?= e($_SESSION['nombre'] ?? '') ?>)</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</header>
<main id="contenido" class="contenedor">
