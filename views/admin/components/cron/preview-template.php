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

                <div>
                    <a href="<?= backUrl() ?>"><button type="button">Volver</button></a>
                </div>
                <div>
                    <iframe src="<?= e('/admin/pre-vista/plantilla/' . $template) ?>"></iframe>
                </div>
            </div>

        </section>
    </div>
</div>


<?php include __DIR__ . "/../../../components/layouts/admin/footer-admin.php" ?>