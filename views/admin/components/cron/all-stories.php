<?php include __DIR__ . "/../../../components/layouts/admin/head-admin.php" ?>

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

        <?php include __DIR__ . "/../../components/side-menu.php" ?>

        <!-- ===================== CONTENIDO ===================== -->
        <section class="admin__content">
            <div class="admin__panel" id="panel-general" data-admin-panel="general">

                <h2 class="admin__section-title">Historial de tareas programadas</h2>
                <p class="admin__section-desc">Historial de tareas programadas en el sistema.</p>
                <div>
                    <a class="history-info__btn" href="<?= url('admin/crear/tarea') ?>">Crear tarea</a>
                </div>
                <div>
                    <?php if (!empty($stories['data'])): ?>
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
                                    <?php foreach ($stories['data'] as $history): ?>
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
                        <?php if (isset($stories['meta']) && $stories['meta']['last_page'] > 1): ?>
                            <nav class="pagination" aria-label="Paginación">
                                <ul class="pagination__list">
                                    <li class="pagination__item">
                                        <?php if ($stories['meta']['has_prev']): ?>
                                            <a class="pagination__link"
                                                href="?page=<?= (int) ($stories['meta']['current_page'] - 1) ?>">Anterior</a>
                                        <?php else: ?>
                                            <span class="pagination__link pagination__link--disabled">Anterior</span>
                                        <?php endif ?>
                                    </li>

                                    <?php for ($i = 1; $i <= $stories['meta']['last_page']; $i++): ?>
                                        <li class="pagination__item">
                                            <?php if ($i === (int) $stories['meta']['current_page']): ?>
                                                <span class="pagination__link pagination__link--active">
                                                    <?= $i ?>
                                                </span>
                                            <?php else: ?>
                                                <a class="pagination__link" href="?page=<?= $i ?>">
                                                    <?= $i ?>
                                                </a>
                                            <?php endif ?>
                                        </li>
                                    <?php endfor ?>

                                    <li class="pagination__item">
                                        <?php if ($stories['meta']['has_next']): ?>
                                            <a class="pagination__link"
                                                href="?page=<?= (int) ($stories['meta']['current_page'] + 1) ?>">Siguiente</a>
                                        <?php else: ?>
                                            <span class="pagination__link pagination__link--disabled">Siguiente</span>
                                        <?php endif ?>
                                    </li>
                                </ul>

                                <p class="pagination__info">
                                    Mostrando
                                    <?= (int) $stories['meta']['from'] ?>–
                                    <?= (int) $stories['meta']['to'] ?> de
                                    <?= (int) $stories['meta']['total'] ?>
                                </p>
                            </nav>
                        <?php endif ?>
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

<?php include __DIR__ . "/../../../components/layouts/admin/footer-admin.php" ?>