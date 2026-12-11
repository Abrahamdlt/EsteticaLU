<?php
// =========================================
// Estética LU · Explorar (H11)
// =========================================
// La página llega casi vacía: js/explorar.js pide las citas a api.php con fetch
// y las pinta sin recargar mientras escribes (AJAX).
require __DIR__ . '/partes/sesion.php';

$titulo = 'Explorar';
$activa = 'explorar.php';
require __DIR__ . '/partes/cabecera.php';
?>
    <div class="barra">
        <div>
            <h1 class="titulo">Explorar citas</h1>
            <p class="subtitulo" id="estado" role="status">Cargando citas…</p>
        </div>
    </div>

    <form class="buscador buscador--en-vivo tarjeta" id="filtros" role="search">
        <div class="campo buscador__texto">
            <label class="campo__etiqueta" for="q">Buscar mientras escribes</label>
            <input class="campo__control" type="search" id="q" name="q" maxlength="100" autocomplete="off"
                   placeholder="Nombre del cliente o servicio">
        </div>
        <div class="campo">
            <label class="campo__etiqueta" for="filtro-estado">Estado</label>
            <select class="campo__control" id="filtro-estado" name="estado">
                <option value="">Todos</option>
                <?php foreach (ESTADOS as $valor => $texto): ?>
                    <option value="<?= $valor ?>"><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <ul class="lista-filas" id="lista" aria-live="polite"></ul>

    <script src="<?= e(recurso('js/explorar.js')) ?>"></script>
<?php require __DIR__ . '/partes/pie.php'; ?>
