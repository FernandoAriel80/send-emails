<?php
$rolLabel;

switch ($user['role']) {
    case 'owner':
        $rolLabel = "Propietario";
        break;
    case 'admin':
        $rolLabel = "Administrador";
        break;
    case 'employee':
        $rolLabel = "Empleado";
        break;

    default:
        $rolLabel = $user['role'];
        break;
}

?>
<?php include __DIR__ . "/../components/layouts/admin/head-admin.php" ?>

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

                <!-- KPIs -->
                <div class="admin__section">
                    <h2 class="admin__section-title">Resumen general</h2>
                    <p class="admin__section-desc">Indicadores clave del sistema.</p>

                    <div class="admin__stats-grid">
                        <div class="admin__stat">
                            <span class="admin__stat-label">Clientes totales</span>
                            <span class="admin__stat-value"><?= e($dataCustomersCount['countCustomers']) ?></span>
                            <span class="badge badge--ok">+<?= e($dataCustomersCount['countLastMonth']) ?> este mes</span>
                        </div>
                        <div class="admin__stat">
                            <span class="admin__stat-label">Productos activos</span>
                            <span class="admin__stat-value">342</span>
                            <span class="badge badge--ok">+8 nuevos</span>
                        </div>
                        <div class="admin__stat">
                            <span class="admin__stat-label">Ventas del mes</span>
                            <span class="admin__stat-value">$4.820</span>
                            <span class="badge badge--ok">+5.4%</span>
                        </div>
                        <div class="admin__stat">
                            <span class="admin__stat-label">Pendientes</span>
                            <span class="admin__stat-value">17</span>
                            <span class="badge badge--warn">Requiere atención</span>
                        </div>
                    </div>
                </div>

                <!-- Datos del sistema -->
                <div class="admin__section">
                    <h2 class="admin__section-title">Datos del sistema</h2>
                    <p class="admin__section-desc">Información del entorno y la cuenta administradora.</p>

                    <div class="admin__data-grid">
                        <div class="admin__data-item">
                            <span class="admin__data-label">Administrador</span>
                            <span class="admin__data-value"><?= e($user['name'] ?? '—') ?></span>
                        </div>
                        <div class="admin__data-item">
                            <span class="admin__data-label">Correo</span>
                            <span class="admin__data-value"><?= e($user['email'] ?? '—') ?></span>
                        </div>
                        <div class="admin__data-item">
                            <span class="admin__data-label">Rol</span>
                            <span class="admin__data-value">
                                <span class="badge badge--ok"><?= e($rolLabel) ?></span>
                            </span>
                        </div>
                        <div class="admin__data-item">
                            <span class="admin__data-label">Último acceso</span>
                            <span class="admin__data-value"><?= e($user['last_login_at'] ?? '—') ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Aquí irán los demás paneles (users, products, sales, categories) -->

        </section>
    </div>
</div>

<?php include __DIR__ . "/../components/layouts/admin/footer-admin.php" ?>