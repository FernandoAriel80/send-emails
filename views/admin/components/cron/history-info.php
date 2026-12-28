<?php include __DIR__ . "/../../../components/layouts/admin/head-admin.php" ?>

<?php

$daysName = [
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miércoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sábado',
    7 => 'Domingo'
];
?>

<div class="admin">
    <header class="admin__header">
        <h1 class="admin__title">Panel administrativo</h1>
        <p class="admin__subtitle">Resumen general del sistema y accesos rápidos.</p>
    </header>

    <div class="admin__layout">

        <!-- ===================== MENÚ LATERAL ===================== -->

        <?php include __DIR__ . "/../../components/side-menu.php" ?>

        <!-- ===================== CONTENIDO ===================== -->
        <section class="admin__content">
            <div class="admin__panel" id="panel-general" data-admin-panel="general">

                <h2 class="admin__section-title">Info de correo programadas</h2>
                <p class="admin__section-desc">Info de correo programadas en el sistema.</p>
                <div class="history-info__actions">
                    <button class="history-info__btn"><a href="<?= e('/admin/tareas') ?>">Volver</a></button>
                </div>
                <div class="admin_state_container history-info">

                    <div class="history-info__list">
                        <p class="history-info__item"><span class="history-info__label">ID:</span>
                            <?= e($history['id']) ?></p>
                        <p class="history-info__item"><span class="history-info__label">Tipo de tarea:</span>
                            <?= e($history['task_type']) ?></p>
                        <p class="history-info__item"><span class="history-info__label">Estado:</span>
                            <?= e($history['status']) ?></p>
                        <p class="history-info__item"><span class="history-info__label">Intentos:</span>
                            <?= e($history['attempts']) ?></p>
                        <p class="history-info__item"><span class="history-info__label">Error:</span>
                            <?= e($history['error_message']) ?></p>
                        <p class="history-info__item"><span class="history-info__label">Creado:</span>
                            <?= e($history['created_at']) ?></p>
                        <p class="history-info__item"><span class="history-info__label">Procesado:</span>
                            <?= e($history['processed_at']) ?></p>
                    </div>

                    <div class="history-info__payload">
                        <h3 class="history-info__payload-title">Payload</h3>
                        <div class="history-info__payload-grid">
                            <?php if (is_array($history['payload'])): ?>
                                <?php foreach ($history['payload'] as $key => $value): ?>
                                    <p class="history-info__item">
                                        <span class="history-info__label"><?= e($key) ?>:</span>
                                        <?= e(is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>
                                    </p>
                                <?php endforeach ?>
                            <?php else: ?>
                                <p class="history-info__item">
                                    <span class="history-info__label">Payload:</span>
                                    <?= e((string) $history['payload']) ?>
                                </p>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>