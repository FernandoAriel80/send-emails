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

                <h2 class="admin__section-title">Crear tareas programadas</h2>
                <p class="admin__section-desc">Crear tareas programadas en el sistema.</p>
                <div class="admin_state_container">
                    <div>
                        <span>Estado: <?= $schedule['is_active'] == 1 ? 'Activo' : 'Desactivado' ?></span>
                        <form action="<?= e('/admin/actualizar/tarea/activar/' . $schedule['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit"><?= $schedule['is_active'] == 1 ? 'Desactivar' : 'Activar' ?></button>
                        </form>
                    </div>
                </div>

                <div class="admin-update-container">
                    <div class="create-cron-form">
                        <h2>Nueva tarea de correo</h2>

                        <form action="<?= e('/admin/actualizar/tarea/' . $schedule['id']) ?>" method="POST" novalidate>

                            <?= csrf_field() ?>

                            <label for="subject">Asunto</label>
                            <input type="text" id="subject" name="subject" required maxlength="255"
                                value="<?= old('subject') == '' ? $schedule['subject'] : old('subject') ?>">

                            <?php if (formError('subject')): ?>
                                <span style="color: red;">
                                    <?= formError('subject') ?>
                                </span>
                            <?php endif ?>

                            <label for="body">Mensaje</label>

                            <textarea name="body" id="body"
                                placeholder="Mensaje del cuerpo del correo."><?= old('body') == '' ? $schedule['body'] : old('body') ?></textarea>
                            <?php if (formError('body')): ?>
                                <span style="color: red;">
                                    <?= formError('body') ?>
                                </span>
                            <?php endif ?>


                            <label for="send_time">Hora de envío</label>
                            <input type="time" id="send_time" name="send_time" required
                                value="<?= old('send_time') == '' ? $schedule['send_time'] : old('send_time') ?>">
                            <?php if (formError('send_time')): ?>
                                <span style="color: red;">
                                    <?= formError('send_time') ?>
                                </span>
                            <?php endif ?>

                            <fieldset>
                                <legend>Días de la semana</legend>
                                <?php foreach ($daysName as $key => $value): ?>
                                    <label class="label-input"><input type="checkbox" name="days[]" value="<?= $key ?>"
                                            <?= in_array($key, $schedule['days']) ? 'checked' : '' ?>>
                                        <?= $value ?>
                                    </label>
                                <?php endforeach ?>
                            </fieldset>
                            <?php if (formError('days')): ?>
                                <span style="color: red;">
                                    <?= formError('days') ?>
                                </span>
                            <?php endif ?>
                            <button type="submit">Guardar cambios</button>
                        </form>
                    </div>
                    <div class="create-cron-form">
                        <h2>Nueva tarea de correo</h2>
                        <form action="<?= e('/admin/create/resipients/' . $schedule['id']) ?>" method="post" novalidate>
                            <fieldset>
                                <legend>Destinatarios</legend>
                                <div id="recipient-container">
                                    <div class="recipient-row">
                                        <?= csrf_field() ?>
                                        <input type="email" name="recipient" placeholder="correo@ejemplo.com" required
                                            value="<?= old('recipient') == '' ? $schedule['recipient'] : old('recipient') ?>">

                                        <?php if (formError('recipient')): ?>
                                            <span style="color: red;">
                                                <?= formError('recipient') ?>
                                            </span>
                                        <?php endif ?>


                                        <input type="text" name="recipient_name" placeholder="Nombre (opcional)"
                                            value="<?= old('recipient_name') == '' ? $schedule['recipient_name'] : old('recipient_name') ?>">

                                        <?php if (formError('recipient_name')): ?>
                                            <span style="color: red;">
                                                <?= formError('recipient_name') ?>
                                            </span>
                                        <?php endif ?>
                                    </div>
                                </div>
                                <button type="submit">+ Añadir destinatario</button>
                            </fieldset>
                        </form>
                        <div>
                            <?php if (!empty($schedule['emails'])): ?>
                                <div class="cron-table-wrap">
                                    <table class="cron-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nombre</th>
                                                <th>Correo</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($schedule['emails'] as $value): ?>
                                                <tr>
                                                    <td><?= e($value['id']) ?></td>
                                                    <td><?= e($value['name']) ?></td>
                                                    <td><?= e($value['email']) ?></td>
                                                    <td class="cron-table__actions">
                                                        <div class="cron-table__action">
                                                            <button type="button" class="cron-table__btn">Actualizar</button>
                                                        </div>
                                                        <div class="cron-table__action">
                                                            <form
                                                                action="<?= e('/admin/eliminar/tarea/activar/' . $value['id']) ?>"
                                                                method="post" class="cron-table__form">
                                                                <?= csrf_field() ?>
                                                                <button type="submit"
                                                                    class="cron-table__btn cron-table__btn--danger">Eliminar</button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p>no tiene correos asignados</p>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include __DIR__ . "/../../../components/layouts/admin/footer-admin.php" ?>