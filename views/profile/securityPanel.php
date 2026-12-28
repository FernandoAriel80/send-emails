<?php include __DIR__ . "/components/headProfile.php" ?>

<!-- ---------- PANEL: SEGURIDAD ---------- -->
<div class="profile__panel" id="panel-security" data-profile-panel="security">
    <div class="profile__section">
        <h2 class="profile__section-title">Cambiar contraseña</h2>
        <p class="profile__section-desc">Actualice su contraseña de acceso. Le recomendamos utilizar una diferente a la
            de otros sitios. Al cambiarla, se cerrarán todas las sesiones vinculadas. </p>
        <form class="auth-form" action="/profile/change-password/<?= e($user['id']) ?>" method="POST" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="current_password">Contraseña actual</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                    placeholder="••••••••" required minlength="8" value="<?= old('current_password') ?>">
                <?php if (!empty(formError('current_password'))): ?>
                    <span class="form-error">
                        <?= formError('current_password') ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="new_password">Nueva contraseña</label>
                <input type="password" id="new_password" name="new_password" autocomplete="new-password"
                    placeholder="••••••••" required minlength="8">
                <?php if (!empty(formError('new_password'))): ?>
                    <span class="form-error">
                        <?= formError('new_password') ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="new_password_confirmed">Confirmar nueva contraseña</label>
                <input type="password" id="new_password_confirmed" name="new_password_confirmed"
                    autocomplete="new-password" placeholder="••••••••" required minlength="8">
                <?php if (!empty(formError('new_password_confirmed'))): ?>
                    <span class="form-error">
                        <?= formError('new_password_confirmed') ?>
                    </span>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="show_password">
                    <input type="checkbox" id="show_password"> Mostrar contraseñas
                </label>
            </div>

            <div class="auth-form-actions">
                <button type="button" class="btn btn--primary" data-modal-target="modal-change-password">
                    Guardar nueva contraseña
                </button>
            </div>

            <?= view('components/common/decision-model', [
                'id' => 'modal-change-password',
                'title' => '¿Cambiar contraseña?',
                'text' => 'Se actualizará tu contraseña de acceso. Deberás usarla la próxima vez que inicies sesión.',
                'confirm' => 'Sí, cambiar contraseña',
                'cancel' => 'No, cancelar',
                'variant' => 'primary',
            ]) ?>
        </form>
    </div>

    <!-- Zona de peligro -->
    <div class="profile__section">
        <div class="profile__danger">
            <h2 class="profile__danger-title">Eliminar cuenta</h2>
            <p class="profile__danger-text">
                Esta acción es permanente y no se puede deshacer. Se eliminarán todos tus datos,
                historial y configuraciones asociadas a tu cuenta.
            </p>
            <form action="/profile/delete-account/<?= $user['id'] ?>" method="POST" class="auth-form">
                <?= csrf_field() ?>
                <div class="profile__danger-actions">
                    <button type="button" class="btn-danger-outline" data-modal-target="modal-delete-account">
                        <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Eliminar mi cuenta
                    </button>
                </div>
                <?= view('components/common/decision-model', [
                    'id' => 'modal-delete-account',
                    'title' => '¿Eliminar tu cuenta?',
                    'text' => 'Esta acción es permanente. Se eliminarán todos tus datos y no podrás recuperarlos.',
                    'confirm' => 'Sí, eliminar mi cuenta',
                    'cancel' => 'No, cancelar',
                    'variant' => 'danger',
                ]) ?>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('show_password').addEventListener('change', function () {
        const type = this.checked ? 'text' : 'password';
        document.getElementById('current_password').type = type;
        document.getElementById('new_password').type = type;
        document.getElementById('new_password_confirmed').type = type;
    });
</script>

<?php include __DIR__ . "/components/footerProfile.php" ?>