<?php
// Una cita como fila de la lista (la usan index.php y citas.php).
// Antes de incluirla: $c = la cita (con cliente, servicio, telefono…) y $volver = 'agenda' o 'citas'.
// $mostrarFecha = true en citas.php (en la agenda ya se sabe el día).
$c_id = (int) $c['id'];
?>
<li class="fila tarjeta fila--<?= e($c['estado']) ?>">
    <div class="fila__hora">
        <span class="fila__inicio"><?= e(hora($c['hora_inicio'])) ?></span>
        <span class="fila__fin"><?= e(hora($c['hora_fin'])) ?></span>
    </div>
    <div class="fila__principal">
        <h2 class="fila__titulo"><?= e($c['cliente']) ?></h2>
        <p class="fila__meta">
            <?= !empty($mostrarFecha) ? e(fecha_corta($c['fecha'])) . ' · ' : '' ?><?= e($c['servicio']) ?> · <?= e(dinero($c['precio'])) ?>
            <?= $c['telefono'] !== null ? ' · ' . e($c['telefono']) : '' ?>
        </p>
        <?php if ($c['notas'] !== null): ?>
            <p class="fila__nota"><?= e($c['notas']) ?></p>
        <?php endif; ?>
        <span class="insignia insignia--<?= e($c['estado']) ?>"><?= e(ESTADOS[$c['estado']]) ?></span>
    </div>
    <div class="fila__acciones">
        <?php foreach (['atendida' => 'Atendida', 'cancelada' => 'Cancelar', 'pendiente' => 'Pendiente'] as $estado => $texto): ?>
            <?php if ($estado !== $c['estado']): ?>
                <form class="en-linea" method="post" action="cita_estado.php">
                    <input type="hidden" name="id" value="<?= $c_id ?>">
                    <input type="hidden" name="estado" value="<?= $estado ?>">
                    <input type="hidden" name="volver" value="<?= e($volver) ?>">
                    <button class="boton boton--secundario boton--chico" type="submit">
                        <?= $texto ?><span class="visualmente-oculto"> la cita de <?= e($c['cliente']) ?> a las <?= e(hora($c['hora_inicio'])) ?></span>
                    </button>
                </form>
            <?php endif; ?>
        <?php endforeach; ?>
        <a class="boton boton--secundario boton--chico" href="cita_form.php?id=<?= $c_id ?>">
            Editar<span class="visualmente-oculto"> la cita de <?= e($c['cliente']) ?></span>
        </a>
        <?php if ($volver === 'citas'): ?>
            <a class="boton boton--peligro boton--chico" href="cita_borrar.php?id=<?= $c_id ?>">
                Borrar<span class="visualmente-oculto"> la cita de <?= e($c['cliente']) ?></span>
            </a>
        <?php endif; ?>
    </div>
</li>
