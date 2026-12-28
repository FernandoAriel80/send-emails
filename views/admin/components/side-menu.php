<div class="admin__menu-toggle-wrap">
    <button type="button" class="admin__menu-toggle" aria-expanded="false" aria-controls="admin-menu">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3 6h18M3 12h18M3 18h18" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" />
        </svg>
        <span>Menú</span>
    </button>
</div>

<aside class="admin__menu" id="admin-menu" aria-label="Secciones de administración">
    <ul class="admin__menu-list">
        <li>
            <a class="admin__menu-btn is-active" data-admin-tab="general" href="<?= url('admin/general') ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="2" />
                    <rect x="14" y="3" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="2" />
                    <rect x="3" y="14" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="2" />
                    <rect x="14" y="14" width="7" height="7" rx="1" fill="none" stroke="currentColor"
                        stroke-width="2" />
                </svg>
                General
            </a>
        </li>
        <li>
            <details class="admin__menu-group">
                <summary class="admin__menu-btn admin__menu-btn--toggle">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="9" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2" />
                        <path d="M2 21c0-4 3-6 7-6s7 2 7 6" fill="none" stroke="currentColor" stroke-width="2" />
                        <path d="M16 4a4 4 0 0 1 0 8M22 21c0-3-2-5-5-6" fill="none" stroke="currentColor"
                            stroke-width="2" />
                    </svg>
                    <span>Usuarios</span>
                    <svg class="admin__menu-chevron" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </summary>

                <ul class="admin__submenu">
                    <li>
                        <a class="admin__menu-btn" data-admin-tab="users" href="<?= url('admin/empleados') ?>">
                            Empleados
                        </a>
                    </li>
                    <li>
                        <a class="admin__menu-btn" data-admin-tab="users" href="<?= url('admin/clientes') ?>">
                            Clientes
                        </a>
                    </li>
                </ul>
            </details>
        </li>
        <li>
            <a class="admin__menu-btn" data-admin-tab="sales" href="<?= url('admin/tareas') ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 19V5a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z" fill="none"
                        stroke="currentColor" stroke-width="2" />
                    <path d="M8 12h8M8 16h5" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" />
                </svg>
                Tareas
            </a>
        </li>
        <!--  <li>
            <details class="admin__menu-group">
                <summary class="admin__menu-btn admin__menu-btn--toggle">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 8l-9-5-9 5v8l9 5 9-5V8z" fill="none" stroke="currentColor" stroke-width="2" />
                        <path d="M3 8l9 5 9-5M12 13v8" fill="none" stroke="currentColor" stroke-width="2" />
                    </svg>
                    <span>Catálogo</span>
                    <svg class="admin__menu-chevron" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </summary>

                <ul class="admin__submenu">
                    <li>
                        <a class="admin__menu-btn" data-admin-tab="users" href="<?= url('admin/productos') ?>">
                            Productos
                        </a>
                    </li>
                    <li>
                        <a class="admin__menu-btn" data-admin-tab="users" href="<?= url('admin/categories') ?>">
                            Categorías
                        </a>
                    </li>
                    <li>
                        <a class="admin__menu-btn" data-admin-tab="users" href="<?= url('admin/clientes') ?>">
                            Atributos
                        </a>
                    </li>
                </ul>
            </details>
        </li>
        <li>
            <a class="admin__menu-btn" data-admin-tab="sales" href="<?= url('admin/ventas') ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 19V5a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z" fill="none"
                        stroke="currentColor" stroke-width="2" />
                    <path d="M8 12h8M8 16h5" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" />
                </svg>
                Ventas
            </a>
        </li>
        <li>
            <a class="admin__menu-btn" data-admin-tab="categories" href="<?= url('admin/categorias') ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 7h18M3 12h18M3 17h18" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" />
                </svg>
                Categorías
            </a>
        </li> -->
    </ul>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.querySelector('.admin__menu-toggle');
        var menu = document.getElementById('admin-menu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', function () {
            var open = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        // Cerrar al hacer click en un enlace (solo en móvil/tablet)
        menu.addEventListener('click', function (e) {
            if (e.target.closest('a') && window.matchMedia('(max-width: 900px)').matches) {
                menu.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Al pasar a desktop, asegurar que no quede "abierto"
        var mq = window.matchMedia('(min-width: 901px)');
        if (mq.addEventListener) {
            mq.addEventListener('change', function (e) {
                if (e.matches) {
                    menu.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>