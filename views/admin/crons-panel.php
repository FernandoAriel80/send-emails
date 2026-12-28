<?php include __DIR__ . "/../components/layouts/admin/head-admin.php" ?>

<?php
$daysName = [
    1 => 'Lu',
    2 => 'Ma',
    3 => 'Mi',
    4 => 'Ju',
    5 => 'Vi',
    6 => 'Sá',
    7 => 'Do'
];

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

        <?php include __DIR__ . "/components/side-menu.php" ?>

        <!-- ===================== CONTENIDO ===================== -->
        <section class="admin__content">
            <div class="admin__panel" id="panel-general" data-admin-panel="general">

                <h2 class="admin__section-title">Tareas programadas</h2>
                <p class="admin__section-desc">Tareas programadas en el sistema.</p>
                <div>
                    <a class="history-info__btn" href="<?= url('admin/crear/tarea') ?>">Crear tarea</a>

                    <?php if (!empty($schedules)): ?>
                        <div class="cron-table-wrap">
                            <table class="cron-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Asunto</th>
                                        <th>Envio Hora</th>
                                        <th>Dias de la semana</th>
                                        <th>Activo</th>
                                        <th>Ultima ejecución</th>
                                        <th>Creado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($schedules as $schedule): ?>
                                        <tr>
                                            <td><?= e($schedule['id']) ?></td>
                                            <td><?= e($schedule['name']) ?></td>
                                            <td><?= e($schedule['subject']) ?></td>
                                            <td><?= e($schedule['send_time']) ?></td>
                                            <td>
                                                <?php foreach (explode(',', $schedule['days_of_week']) as $value): ?>
                                                    <?= e($daysName[$value]) ?>
                                                <?php endforeach ?>
                                            </td>
                                            <td><?= e($schedule['is_active'] == 1 ? 'Activo' : 'Desactivado') ?></td>
                                            <td><?= e($schedule['last_run_date']) ?></td>
                                            <td><?= e($schedule['created_at']) ?></td>
                                            <td><a class="history-info__btn"
                                                    href="<?= e('/admin/actualizar/tarea/' . $schedule['id']) ?>">Editar</a>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="more-btn-container">
                            <a class="more__btn" href="<?= url('admin/tareas/todas-las-tareas') ?>">ver más</a>
                        </div>
                    <?php else: ?>
                        <div>
                            <p>No hay tareas programadas</p>
                        </div>
                    <?php endif ?>
                </div>
                <div>
                    <h3>Historial de correos</h3>
                    <?php if (!empty($stories)): ?>
                        <div class="cron-table-wrap">
                            <table class="cron-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tarea Tipo</th>
                                        <th>Remitente</th>
                                        <th>Estado</th>
                                        <th>Intentos</th>
                                        <th>Fecha de creación</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stories as $history): ?>
                                        <tr>
                                            <td><?= e($history['id']) ?></td>
                                            <td><?= e($history['task_type']) ?></td>
                                            <td><?= e($history['payload']['recipient_name']) ?></td>
                                            <td><?= e($statusSend[$history['status']]) ?></td>
                                            <td><?= e($history['attempts']) ?></td>
                                            <td><?= e($history['created_at']) ?></td>
                                            <td><a class="history-info__btn"
                                                    href="<?= e('/admin/ver/historial/' . $history['id']) ?>">Ver</a>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="more-btn-container">
                            <a class="more__btn" href="<?= url('admin/tareas/todo-el-historial') ?>">ver más</a>
                        </div>
                    <?php else: ?>
                        <div>
                            <p>No hay Historial de tareas ejecutadas</p>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include __DIR__ . "/../components/layouts/admin/footer-admin.php" ?>