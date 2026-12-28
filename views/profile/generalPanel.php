<?php include __DIR__ . "/components/headProfile.php" ?>
<!-- ---------- PANEL: GENERAL ---------- -->
<div class="profile__panel" id="panel-general" data-profile-panel="general">
    <div class="profile__section">
        <h2 class="profile__section-title">Datos de la cuenta</h2>
        <p class="profile__section-desc">Información asociada a tu cuenta.</p>

        <div class="profile__data-grid">
            <div class="profile__data-item">
                <span class="profile__data-label">Nombre</span>
                <span class="profile__data-value">
                    <?= e($user['name'] ?? '—') ?>
                </span>
            </div>

            <div class="profile__data-item">
                <span class="profile__data-label">Correo electrónico</span>
                <span class="profile__data-value">
                    <?= e($user['email'] ?? '—') ?>
                </span>
            </div>

            <div class="profile__data-item">
                <span class="profile__data-label">Estado del correo</span>
                <span class="profile__data-value">
                    <?php if ($user['is_verified']): ?>
                        <span class="badge badge--ok">Verificado</span>
                    <?php else: ?>
                        <span class="badge badge--warn">Sin verificar</span>
                    <?php endif; ?>
                </span>
            </div>

            <div class="profile__data-item">
                <span class="profile__data-label">Miembro desde</span>
                <span class="profile__data-value">
                    <?= e($user['created_at']) ?>
                </span>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/components/footerProfile.php" ?>