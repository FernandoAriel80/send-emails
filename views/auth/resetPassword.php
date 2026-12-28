<?php include __DIR__ . "/../components/layouts/auth/head-auth.php" ?>

<section class="auth-card">
    <?= view('components/partials/brand') ?>

    <header class="auth-header">
        <h1>Nueva contraseña</h1>
        <p>Elegí una contraseña nueva para tu cuenta.</p>
    </header>

    <form class="auth-form" action="/restablecer-contrasena" method="POST" novalidate>
        <?= csrf_field() ?>

        <input type="hidden" name="token" value="<?= e($token) ?>">
        <input type="hidden" name="id" value="<?= e($id) ?>">

        <div class="form-group">
            <label for="password">Nueva contraseña</label>
            <input type="password" id="password" name="password" autocomplete="new-password" placeholder="••••••••"
                required minlength="8">
            <?php if (!empty(formError('password'))): ?>
                <span class="form-error">
                    <?= formError('password') ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password_confirmed">Confirmar contraseña</label>
            <input type="password" id="password_confirmed" name="password_confirmed" autocomplete="new-password"
                placeholder="••••••••" required minlength="8">
            <?php if (!empty(formError('password_confirmed'))): ?>
                <span class="form-error">
                    <?= formError('password_confirmed') ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="show_password">
                <input type="checkbox" id="show_password"> Mostrar contraseñas
            </label>
        </div>

        <button type="submit" class="btn-primary">Guardar nueva contraseña</button>

        <p class="auth-link">
            <a href="/inicia-sesion">Volver al inicio de sesión</a>
        </p>
    </form>
</section>

<script>
    document.getElementById('show_password').addEventListener('change', function () {
        const type = this.checked ? 'text' : 'password';
        document.getElementById('password').type = type;
        document.getElementById('password_confirmed').type = type;
    });
</script>

<?php include __DIR__ . "/../components/layouts/auth/footer-auth.php" ?>