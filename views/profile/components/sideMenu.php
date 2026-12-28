<!-- ===================== MENÚ LATERAL ===================== -->
<aside class="profile__menu" aria-label="Secciones del perfil">
    <ul class="profile__menu-list">
        <li>
            <a class="profile__menu-btn is-active" data-profile-tab="general"
                href="<?= url('perfil/general/' . $user['id']) ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2" />
                    <path d="M4 21c0-4 4-6 8-6s8 2 8 6" fill="none" stroke="currentColor" stroke-width="2" />
                </svg>
                General
            </a>
        </li>
        <li>
            <a class="profile__menu-btn" data-profile-tab="security"
                href="<?= url('perfil/seguridad/' . $user['id']) ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="4" y="10" width="16" height="10" rx="2" fill="none" stroke="currentColor"
                        stroke-width="2" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="2" />
                </svg>
                Seguridad
            </a>
        </li>
    </ul>
</aside>