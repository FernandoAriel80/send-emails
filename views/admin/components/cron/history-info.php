<?php include __DIR__ . "/../../../components/layouts/admin/head-admin.php" ?>

<?php
$statusSend = [
    2 => 'éxito',
    3 => 'fallo definitivo'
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
                    <a class="history-info__btn" href="<?= e('/admin/tareas') ?>">Volver</a>
                </div>
                <div class="admin_state_container history-info">

                    <div class="history-info__list">
                        <p class="history-info__item"><span class="history-info__label">ID:</span>
                            <?= e($history['id']) ?>
                        </p>
                        <p class="history-info__item"><span class="history-info__label">Tipo de tarea:</span>
                            <?= e($history['task_type']) ?>
                        </p>
                        <p class="history-info__item"><span class="history-info__label">Estado:</span>
                            <?= e($statusSend[$history['status']]) ?>
                        </p>
                        <p class="history-info__item"><span class="history-info__label">Intentos:</span>
                            <?= e($history['attempts']) ?>
                        </p>
                        <p class="history-info__item"><span class="history-info__label">Error:</span>
                            <?= e($history['error_message']) ?>
                        </p>
                        <p class="history-info__item"><span class="history-info__label">Creado:</span>
                            <?= e($history['created_at']) ?>
                        </p>
                        <p class="history-info__item"><span class="history-info__label">Procesado:</span>
                            <?= e($history['processed_at']) ?>
                        </p>
                    </div>

                    <div class="history-info__payload">
                        <h3 class="history-info__payload-title">Payload</h3>
                        <div class="history-info__payload-grid">
                            <p class="history-info__item">
                                <span class="history-info__label">ID de tarea:</span>
                                <a class="history-info__btn"
                                    href="<?= e('/admin/actualizar/tarea/' . $history['payload']['schedule_id']) ?>"><?= e($history['payload']['schedule_id']) ?></a>
                            </p>
                            <p class="history-info__item">
                                <span class="history-info__label">Hora programada:</span>
                                <?= e($history['payload']['send_time']) ?>
                            </p>
                            <p class="history-info__item">
                                <span class="history-info__label">ID de destinatario:</span>
                                <?= e($history['payload']['recipient_id']) ?>
                            </p>
                            <p class="history-info__item">
                                <span class="history-info__label">Nombre:</span>
                                <?= e($history['payload']['recipient_name']) ?>
                            </p>
                            <p class="history-info__item">
                                <span class="history-info__label">Correo:</span>
                                <?= e($history['payload']['recipient_email']) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>