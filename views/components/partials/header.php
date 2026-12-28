<header class="site-header">
    <div class="site-header__inner">
        <!-- Logo -->
        <a href="/" class="site-header__brand" aria-label="Ir al inicio">
            <span class="site-header__logo">
                <!-- Reemplaza con tu <img> si prefieres -->
                <svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true">
                    <rect width="32" height="32" rx="8" fill="var(--color-primary)" />
                    <path d="M9 21L16 9l7 12h-3l-4-7-4 7z" fill="#fff" />
                </svg>
            </span>
            <span class="site-header__brand-name">MiEmpresa</span>
        </a>

        <!-- Botón hamburguesa (móvil) -->
        <button class="site-header__toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false"
            aria-controls="siteNav">
            <span></span><span></span><span></span>
        </button>

        <!-- Navegación -->
        <nav class="site-header__nav" id="siteNav" aria-label="Navegación principal">
            <ul class="site-header__nav-list">
                <li><a href="/" class="site-header__link">Inicio</a></li>
                <li><a href="/servicios" class="site-header__link">Servicios</a></li>
                <li><a href="/contacto" class="site-header__link">Contacto</a></li>
            </ul>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="site-header__user">
                    <button class="site-header__user-btn" id="userMenuToggle" aria-haspopup="true" aria-expanded="false"
                        aria-controls="userMenu">
                        <span class="site-header__avatar" aria-hidden="true">
                            <?= e(toInitials($_SESSION['user_name'])) ?>
                        </span>
                        <span class="site-header__user-name">
                            <?= e($_SESSION['user_name']) ?>
                        </span>
                        <svg class="site-header__chevron" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div class="site-header__dropdown" id="userMenu" role="menu">
                        <div class="site-header__dropdown-head">
                            <span class="site-header__dropdown-label">Sesión iniciada como</span>
                            <span class="site-header__dropdown-email">
                                <?= e($_SESSION['user_email']) ?>
                            </span>
                        </div>
                        <ul class="site-header__dropdown-list">
                            <li>
                                <a href="/perfil/general/<?= $_SESSION['user_id'] ?>" role="menuitem"
                                    class="site-header__dropdown-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2" />
                                        <path d="M4 21c0-4 4-6 8-6s8 2 8 6" fill="none" stroke="currentColor"
                                            stroke-width="2" />
                                    </svg>
                                    Perfil
                                </a>
                            </li>
                            <li>
                                <a href="/dashboard" role="menuitem" class="site-header__dropdown-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="9" rx="1" fill="none" stroke="currentColor"
                                            stroke-width="2" />
                                        <rect x="14" y="3" width="7" height="5" rx="1" fill="none" stroke="currentColor"
                                            stroke-width="2" />
                                        <rect x="14" y="12" width="7" height="9" rx="1" fill="none" stroke="currentColor"
                                            stroke-width="2" />
                                        <rect x="3" y="16" width="7" height="5" rx="1" fill="none" stroke="currentColor"
                                            stroke-width="2" />
                                    </svg>
                                    Dashboard
                                </a>
                            </li>
                            <?php if (in_array($_SESSION['user_role'], ['admin', 'owner', 'employee'])): ?>
                                <li>
                                    <a href="/admin/general" role="menuitem" class="site-header__dropdown-item">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-user-round-shield preview-icon">
                                            <path d="M2 21a8 8 0 0 1 8-8 5 5 0 1 1 4.845-3.759" />
                                            <path
                                                d="M22 17.5c0 2.5-1.75 3.75-3.83 4.474a.5.5 0 0 1-.335-.005C15.75 21.25 14 20 14 17.5V14a.5.5 0 0 1 .5-.499c1 0 2.25-.6 3.12-1.36a.6.6 0 0 1 .76-.001c.875.765 2.12 1.36 3.12 1.36a.5.5 0 0 1 .5.5z" />
                                        </svg>
                                        Admin Panel
                                    </a>
                                </li>
                            <?php endif ?>
                            <li class="site-header__dropdown-sep" role="separator"></li>
                            <li>
                                <form action="/cerrar-sesion" method="POST" class="site-header__logout-form">
                                    <?= csrf_field() ?>
                                    <button type="submit" role="menuitem"
                                        class="site-header__dropdown-item site-header__dropdown-item--danger">
                                        <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M15 12H4m0 0l4-4m-4 4l4 4" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M10 4h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-8" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                        </svg>
                                        Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="site-header__auth">
                    <a href="/inicia-sesion" class="site-header__link">Iniciar sesión</a>
                    <a href="/registrarse" class="site-header__cta">Registrarme</a>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>

<script>
    (() => {
        const navToggle = document.getElementById('navToggle');
        const nav = document.getElementById('siteNav');
        const userBtn = document.getElementById('userMenuToggle');
        const userMenu = document.getElementById('userMenu');

        // Toggle menú móvil
        navToggle?.addEventListener('click', () => {
            const open = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!open));
            nav.classList.toggle('is-open', !open);
        });

        // Toggle dropdown usuario
        userBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = userBtn.getAttribute('aria-expanded') === 'true';
            userBtn.setAttribute('aria-expanded', String(!open));
            userMenu.classList.toggle('is-open', !open);
        });

        // Cerrar al hacer click fuera
        document.addEventListener('click', (e) => {
            if (userMenu && !userMenu.contains(e.target) && !userBtn.contains(e.target)) {
                userBtn.setAttribute('aria-expanded', 'false');
                userMenu.classList.remove('is-open');
            }
        });

        // Cerrar con Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                userBtn?.setAttribute('aria-expanded', 'false');
                userMenu?.classList.remove('is-open');
                navToggle?.setAttribute('aria-expanded', 'false');
                nav?.classList.remove('is-open');
            }
        });
    })();
</script>