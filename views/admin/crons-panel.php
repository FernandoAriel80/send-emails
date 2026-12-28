<?php include __DIR__ . "/../components/layouts/admin/head-admin.php" ?>

<?php
$statusSend = [
    2 => 'éxito',
    3 => 'fallo definitivo'
]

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
                    <button type="button">
                        <a href="<?= url('admin/crear/tarea') ?>">Crear tarea</a>
                    </button>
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
                                            <td><?= e($schedule['days_of_week']) ?></td>
                                            <td><?= e($schedule['is_active'] == 1 ? 'Activo' : 'Desactivado') ?></td>
                                            <td><?= e($schedule['last_run_date']) ?></td>
                                            <td><?= e($schedule['created_at']) ?></td>
                                            <td><button><a
                                                        href="<?= e('/admin/actualizar/tarea/' . $schedule['id']) ?>">Editar</a></button>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif ?>
                </div>
                <div>
                    <h3>Historial de correos</h3>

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
                                        <td><button><a
                                                    href="<?= e('/admin/ver/historial/' . $history['id']) ?>">Ver</a></button>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include __DIR__ . "/../components/layouts/admin/footer-admin.php" ?>