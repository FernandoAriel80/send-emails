<?php include __DIR__ . "/../../../components/layouts/admin/head-admin.php" ?>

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

                <div class="create-cron-form">
                    <h2>Nueva tarea de correo</h2>

                    <form action="/admin/crear/tarea" method="POST" novalidate>

                        <?= csrf_field() ?>

                        <!--  <label for="name">Nombre de la tarea</label>
                        <input type="text" id="name" name="name" required maxlength="100"> -->

                        <label for="subject">Asunto</label>
                        <input type="text" id="subject" name="subject" required maxlength="255"
                            value="<?= old('subject') ?>">

                        <?php if (formError('subject')): ?>
                            <span style="color: red;">
                                <?= formError('subject') ?>
                            </span>
                        <?php endif ?>
                        <label for="body">Mensaje</label>
                        <textarea name="body" id="body"
                            placeholder="Mensaje del cuerpo del correo."><?= old('body') ?></textarea>
                        <?php if (formError('body')): ?>
                            <span style="color: red;">
                                <?= formError('body') ?>
                            </span>
                        <?php endif ?>
                        <label for="send_time">Hora de envío</label>
                        <input type="time" id="send_time" name="send_time" required value="<?= old('send_time') ?>">
                        <?php if (formError('send_time')): ?>
                            <span style="color: red;">
                                <?= formError('send_time') ?>
                            </span>
                        <?php endif ?>

                        <fieldset>
                            <legend>Días de la semana</legend>
                            <label><input type="checkbox" name="days[]" value="1" checked> Lunes</label>
                            <label><input type="checkbox" name="days[]" value="2" checked> Martes</label>
                            <label><input type="checkbox" name="days[]" value="3" checked> Miércoles</label>
                            <label><input type="checkbox" name="days[]" value="4" checked> Jueves</label>
                            <label><input type="checkbox" name="days[]" value="5" checked> Viernes</label>
                            <label><input type="checkbox" name="days[]" value="6" checked> Sábado</label>
                            <label><input type="checkbox" name="days[]" value="7" checked> Domingo</label>
                        </fieldset>
                        <?php if (formError('days')): ?>
                            <span style="color: red;">
                                <?= formError('days') ?>
                            </span>
                        <?php endif ?>
                        <button type="submit">Crear tarea</button>
                    </form>
                </div>

                <script>
                    /*    document.getElementById('add-recipient').addEventListener('click', function () {
                           const container = document.getElementById('recipients-container');
                           const row = document.createElement('div');
                           row.className = 'recipient-row';
                           row.innerHTML = `
           <input type="email" name="recipients[]" placeholder="correo@ejemplo.com" required>
           <input type="text" name="recipient_names[]" placeholder="Nombre (opcional)">
       `;
                           container.appendChild(row);
                       }); */
                </script>
            </div>
        </section>
    </div>
</div>

<?php include __DIR__ . "/../../../components/layouts/admin/footer-admin.php" ?>