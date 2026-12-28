<div class="modal" id="<?= e($id) ?>" role="dialog" aria-modal="true" aria-labelledby="<?= e($id) ?>-title" hidden>
    <div class="modal__overlay" data-modal-close></div>

    <div class="modal__dialog" role="document">
        <header class="modal__header">
            <h2 class="modal__title" id="<?= e($id) ?>-title">
                <?= e($title) ?>
            </h2>
            <button type="button" class="modal__close" data-modal-close aria-label="Cerrar">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" />
                </svg>
            </button>
        </header>

        <div id="show-user-container"></div>
    </div>
</div>

<script type="module">
    import { getUser, activeUser } from "<?= asset('js/services/adminServices.js') ?>"
    import { useState } from "<?= asset('js/hooks/hook.js') ?>"

    const dataContainer = document.getElementById('show-user-container');
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(false);

    // ---------- helpers modal ----------
    const openModal = (modal) => {
        if (!modal) return;
        modal.hidden = false;
        document.body.classList.add('modal-open');
        modal.querySelector('[data-modal-close]')?.focus();
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.hidden = true;
        document.body.classList.remove('modal-open');
    };

    // ---------- render ----------
    const renderLoading = () => {
        dataContainer.innerHTML = `<p class="modal__loading">Cargando usuario…</p>`;
    };

    const renderError = () => {
        dataContainer.innerHTML = `<p class="modal__error">No se pudo cargar el usuario.</p>`;
    };

    const escapeHtml = (str) =>
        String(str ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

    const renderUser = () => {
        const u = user.value;
        if (!u) {
            renderLoading();
            return;
        }
        dataContainer.innerHTML = `
            <div class="modal__data-grid">
                <div class="modal__data-item">
                    <span class="modal__data-label">Nombre</span>
                    <span class="modal__data-value">${escapeHtml(u.name)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Email</span>
                    <span class="modal__data-value">${escapeHtml(u.email)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Rol</span>
                    <span class="modal__data-value">
                        <span class="badge ${u.role === 'admin' ? 'badge--ok' : 'badge--warn'}">
                            ${u.role === 'admin' ? 'Administrador' : 'Cliente'}
                        </span>
                    </span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Estado</span>
                    <span class="modal__data-value">
                        <span class="badge ${u.active == 1 ? 'badge--ok' : 'badge--warn'}">
                            ${u.active == 1 ? 'Activo' : 'Inactivo'}
                        </span>
                        <button id="btn-active" class="btn-active-user">${u.active == 1 ? 'Desactivar' : 'Activar'}</button>
                    </span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">ID</span>
                    <span class="modal__data-value">${escapeHtml(u.id)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Creado</span>
                    <span class="modal__data-value">${escapeHtml(u.created_at)}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Ultima Conección</span>
                    <span class="modal__data-value">${escapeHtml(u.last_login_at !== null ? u.last_login_at : 'No tiene')}</span>
                </div>
                <div class="modal__data-item">
                    <span class="modal__data-label">Eliminado</span>
                    <span class="modal__data-value">${escapeHtml(u.deleted_at !== null ? u.deleted_at : 'No tiene')}</span>
                </div>
            </div>
        `;
        const btnActive = document.getElementById('btn-active')
        btnActive.addEventListener('click', () => {
            fetchActiveUser(u.id)
        })
    };

    // ---------- fetch ----------
    const fetchUser = async (id) => {
        setUser(null);
        renderLoading();
        try {
            const data = await getUser(id);
            setUser(data.user);
            renderUser();
        } catch (err) {
            renderError();
        }
    };

    const fetchActiveUser = async (id) => {
        try {
            const data = await activeUser(id);
            fetchUser(id)
        } catch (err) {
            return;
        }
    };

    // ---------- listeners globales ----------
    document.addEventListener('click', async (e) => {
        // 1) Botón "ver" dentro de la tabla
        const actionBtn = e.target.closest('[data-action]');
        if (actionBtn) {
            e.preventDefault();
            const id = actionBtn.dataset.action;
            if (!id) return;

            // Abrimos primero (para que el modal esté visible con el loader)
            const modalId = actionBtn.getAttribute('data-modal-target');
            if (modalId) openModal(document.getElementById(modalId));

            await fetchUser(id);
            return;
        }

        // 2) Botón que abre modal sin fetch (por si lo usás en otro lado)
        const opener = e.target.closest('[data-modal-target]');
        if (opener) {
            e.preventDefault();
            openModal(document.getElementById(opener.getAttribute('data-modal-target')));
            return;
        }

        // 3) Cerrar
        const closer = e.target.closest('[data-modal-close]');
        if (closer) {
            e.preventDefault();
            closeModal(closer.closest('.modal'));
            return;
        }
    });

    // Click en overlay (el overlay tiene data-modal-close, así que el listener de arriba ya lo cubre,
    // pero lo dejamos por compatibilidad si algún overlay no lo tiene)
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal__overlay')) {
            closeModal(e.target.closest('.modal'));
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal:not([hidden])').forEach(closeModal);
        }
    });
</script>

<style>
    /* ---- Modal ---- */
    .modal[hidden] {
        display: none;
    }

    .modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .modal__overlay {
        position: absolute;
        inset: 0;
        background: rgba(38, 70, 83, 0.45);
        backdrop-filter: blur(2px);
    }

    .modal__dialog {
        position: relative;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        width: 100%;
        max-width: 520px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 24px;
        animation: modalIn 0.18s ease;
    }

    @keyframes modalIn {
        from {
            opacity: 0;
            transform: translateY(8px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .modal__title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--color-text);
        margin: 0;
    }

    .modal__close {
        background: transparent;
        border: none;
        color: var(--color-text-muted);
        cursor: pointer;
        padding: 6px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background var(--transition), color var(--transition);
    }

    .modal__close:hover {
        background: var(--color-primary-light);
        color: var(--color-primary);
    }

    .modal__data-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .modal__data-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 12px 14px;
        background: var(--color-background);
        border: 1px solid var(--color-border);
        border-radius: 8px;
    }

    .modal__data-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--color-text-muted);
        font-weight: 600;
    }

    .modal__data-value {
        font-size: 0.92rem;
        color: var(--color-text);
        font-weight: 500;
        word-break: break-word;
    }

    .modal__loading,
    .modal__error {
        text-align: center;
        padding: 24px;
        font-size: 0.9rem;
        color: var(--color-text-muted);
    }

    .modal__error {
        color: var(--color-danger);
    }

    body.modal-open {
        overflow: hidden;
    }

    .btn-active-user {
        border: none;
        background-color: var(--color-primary);
        color: var(--color-primary-light);
        padding: 5px 8px;
        cursor: pointer;
        border-radius: 5px;
        transition: var(--transition);
    }

    .btn-active-user:hover {
        background-color: var(--color-primary-hover);
    }

    @media (max-width: 600px) {
        .modal__data-grid {
            grid-template-columns: 1fr;
        }
    }
</style>