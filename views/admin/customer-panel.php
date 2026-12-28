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

                <h2 class="admin__section-title">Clientes</h2>
                <p class="admin__section-desc">Listado de clientes registrados en el sistema.</p>

                <div class="filters">
                    <div class="filters__field filters__field--search">
                        <label for="search-input-id" class="filters__label">Buscar</label>
                        <input id="search-input-id" type="text" class="filters__input" placeholder="Buscar...">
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
                        <label for="select-sort-id" class="filters__label">Ordenar</label>
                        <select name="sort" id="select-sort-id" class="filters__select">
                            <option value="">Sin ordenar</option>
                            <option value="created_at_desc">Más recientes</option>
                            <option value="created_at_asc">Más antiguos</option>
                            <option value="deleted_at_desc">Más recientes borrados</option>
                            <option value="deleted_at_asc">Más antiguos borrados</option>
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

        <?= view('admin/components/customer-model', [
            'id' => 'model-show-customer',
            'title' => 'Vista del cliente'
        ]) ?>
    </div>
</div>
<script type="module">
    import { getCustomers } from "<?= asset('js/services/adminServices.js') ?>"
    import { useState } from "<?= asset('js/hooks/hook.js') ?>"

    const tableData = document.getElementById('table-data');
    const paginationEl = document.getElementById('pagination');
    const [users, setUsers] = useState([]);
    const [meta, setMeta] = useState({});

    const [page, setPage] = useState(1);
    const [query, setQuery] = useState("");
    const [filters, setFilters] = useState({ active: "" });
    const [sort, setSort] = useState("created_at_desc");

    const setLoading = () => {
        tableData.innerHTML = `<tr><td colspan="5" class="table-empty">Cargando clientes…</td></tr>`;
        paginationEl.innerHTML = '';
    };

    const setError = () => {
        tableData.innerHTML = `<tr><td colspan="5" class="table-empty table-empty--error">Error al cargar clientes.</td></tr>`;
        paginationEl.innerHTML = '';
    };

    const escapeHtml = (str) =>
        String(str ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

    tableData.innerHTML = "<tr>Cargando...<tr>";

    function renderUsers() {

        const list = users.value ?? [];
        if (list.length === 0) {
            tableData.innerHTML = `<tr><td colspan="5" class="table-empty">No hay clientes para mostrar.</td></tr>`;
            return;
        }

        tableData.innerHTML = list.map(user => `
            <tr>
            <td class="cell-truncate"> ${escapeHtml(user.id)}</td>
                <td class="cell-truncate" title="${escapeHtml(user.name)}">${escapeHtml(user.name)}</td>
                <td class="cell-truncate" title="${escapeHtml(user.email)}">${escapeHtml(user.email)}</td>
                <td>
                    <span class="badge ${user.role === 'admin' ? 'badge--ok' : 'badge--warn'}">
                        ${user.role === 'admin' ? 'Administrador' : 'Cliente'}
                    </span>
                </td>
                <td>
                    <span class="badge ${user.active == 1 ? 'badge--ok' : 'badge--warn'}">
                        ${user.active == 1 ? 'Activo' : 'Inactivo'}
                    </span>
                </td>
                <td>${escapeHtml(user.created_at)}</td>
                <td>${user.deleted_at !== null ? escapeHtml(user.deleted_at) : 'Sin borrar'}</td >
        <td>
            <button class="pagination-btn" data-action="${user.id}" aria-label="Editar" data-modal-target="model-show-customer">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-square-pen preview-icon">
                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" /></svg>
            </button>
        </td>
            </tr >
        `).join('');
    }


    const renderPagination = () => {
        const m = meta.value;
        if (!m || m.last_page <= 1) {
            paginationEl.innerHTML = '';
            return;
        }

        const from = m.from ?? 0;
        const to = m.to ?? 0;
        const pages = [];
        const current = m.current_page;
        const last = m.last_page;

        const windowStart = Math.max(2, current - 1);
        const windowEnd = Math.min(last - 1, current + 1);

        pages.push(1);
        if (windowStart > 2) pages.push('...');
        for (let i = windowStart; i <= windowEnd; i++) pages.push(i);
        if (windowEnd < last - 1) pages.push('...');
        if (last > 1) pages.push(last);

        paginationEl.innerHTML = `
        <span class="pagination-info">
            Mostrando ${from}–${to} de ${m.total} 
            </span >
        <div class="pagination-controls">
            <button class="pagination-btn" data-page="${current - 1}" ${m.has_prev ? '' : 'disabled'} aria-label="Anterior">
                ←
            </button>
            ${pages.map(p => p === '...'
            ? `<span class="pagination-ellipsis">…</span>`
            : `<button class="pagination-btn ${p === current ? 'is-active' : ''}" data-page="${p}">${p}</button>`
        ).join('')}
            <button class="pagination-btn" data-page="${current + 1}" ${m.has_next ? '' : 'disabled'} aria-label="Siguiente">
                →
            </button>
        </div>
        `;

        paginationEl.querySelectorAll('[data-page]').forEach(btn => {
            btn.addEventListener('click', () => {
                const currentPage = Number(btn.dataset.page);
                if (currentPage && currentPage !== page) nextPage(currentPage);
            });
        });
    };

    let timer;
    const searchSelect = document.getElementById('search-input-id')
    searchSelect.addEventListener('input', (e) => {
        const value = e.target.value.trim()
        clearTimeout(timer)
        timer = setTimeout(() => {
            setQuery(value)
            loadUsers();
        }, 400)
    });

    const activeSelect = document.getElementById('select-active-id')
    activeSelect.addEventListener('change', (e) => {
        setFilters({
            ...filters.value,
            active: e.target.value
        })
        loadUsers();
    })

    const sortSelect = document.getElementById('select-sort-id')
    sortSelect.addEventListener('change', (e) => {
        setSort(e.target.value)
        loadUsers();
    })

    document.getElementById('btn-clear-filters').addEventListener('click', () => {
        searchSelect.value = "";
        activeSelect.value = "";
        sortSelect.value = "";

        setQuery("");
        setFilters({ active: "" });
        setSort("created_at_desc");
        setPage(1);

        loadUsers();
    });

    const nextPage = (currentPage) => {
        setPage(currentPage)
        loadUsers();
    }

    const loadUsers = async () => {
        if (users.value === []) setLoading();
        try {
            const payload = {
                page: page.value,
                query: query.value,
                sort: sort.value,
                filters: filters.value,
            }
            const data = await getCustomers(payload);
            setUsers(data.users.data);
            setMeta(data.users.meta);
        } catch (err) {
            setError();
            return;
        }
        renderUsers();
        renderPagination();
    };

    document.addEventListener('DOMContentLoaded', () => loadUsers());
</script>
<?php include __DIR__ . "/../components/layouts/admin/footer-admin.php" ?>