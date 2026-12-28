<?php include __DIR__ . "/../components/layouts/admin/head-admin.php" ?>

<div class="admin">
    <header class="admin__header">
        <h1 class="admin__title">Panel administrativo</h1>
    </header>

    <div class="admin__layout">

        <!-- ===================== MENÚ LATERAL ===================== -->

        <?php include __DIR__ . "/components/side-menu.php" ?>

        <!-- ===================== CONTENIDO ===================== -->
        <section class="admin__content">
            <div class="admin__panel" id="panel-general" data-admin-panel="general">

                <h2 class="admin__section-title">Empleados</h2>
                <p class="admin__section-desc">Listado de empleados registrados en el sistema.</p>

                <div>
                    <?php include __DIR__ . "/components/employee/create-employee-modal.php" ?>
                </div>
                <div>
                    <?php include __DIR__ . "/components/employee/update-employee-modal.php" ?>
                </div>
                <div>
                    <?php include __DIR__ . "/components/employee/show-employee-modal.php" ?>
                </div>
                <div class="filters">
                    <div class="filters__field filters__field--search">
                        <label for="search-input-id" class="filters__label">Buscar</label>
                        <input id="search-input-id" type="text" class="filters__input" placeholder="Buscar empleado...">
                    </div>

                    <div class="filters__field">
                        <label for="select-active-id" class="filters__label">Estado</label>
                        <select name="active" id="select-active-id" class="filters__select">
                            <option value="">Todos los estados</option>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>

                    <div class="filters__field">
                        <label for="select-role-id" class="filters__label">Rol</label>
                        <select name="role" id="select-role-id" class="filters__select">
                            <option value="">Todos los roles</option>
                            <option value="owner">Propietario</option>
                            <option value="admin">Administrador</option>
                            <option value="employee">Empleado</option>
                        </select>
                    </div>

                    <div class="filters__field">
                        <label for="select-sort-id" class="filters__label">Ordenar</label>
                        <select name="sort" id="select-sort-id" class="filters__select">
                            <option value="">Orden por defecto</option>
                            <option value="created_at_desc">Más recientes</option>
                            <option value="created_at_asc">Más antiguos</option>
                            <option value="deleted_at_desc">Borrados recientes</option>
                            <option value="deleted_at_asc">Borrados antiguos</option>
                        </select>
                    </div>
                    <div class="filters__field">
                        <button id="btn-clear-filters">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="m7 21-4.3-4.3c-1-1-1-2.5 0-3.4l9.6-9.6c1-1 2.5-1 3.4 0l5.6 5.6c1 1 1 2.5 0 3.4L13 21" />
                                <path d="M22 21H7" />
                                <path d="m5 11 9 9" />
                            </svg>
                            Limpiar filtros
                        </button>
                    </div>
                </div>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Creado</th>
                                <th>Borrado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="table-data"></tbody>
                    </table>

                </div>
                <div class="pagination" id="pagination"></div>
            </div>
        </section>
    </div>
</div>

<script src="<?= asset('js/employee/showAllEmployee.js') ?>" type="module"></script>
<script src="<?= asset('js/employee/createEmployee.js') ?>" type="module"></script>
<script src="<?= asset('js/employee/updateEmployee.js') ?>" type="module"></script>
<script src="<?= asset('js/employee/showEmployee.js') ?>" type="module"></script>
<?php include __DIR__ . "/../components/layouts/admin/footer-admin.php" ?>