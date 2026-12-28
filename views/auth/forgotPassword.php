<?php include __DIR__ . "/../components/layouts/auth/head-auth.php" ?>

<section class="auth-card">
    <?= view('components/partials/brand') ?>

    <header class="auth-header">
        <h1>Recuperar contraseña</h1>
        <p>Ingresá tu correo y te enviaremos un enlace para restablecerla.</p>
    </header>

    <form class="auth-form" action="/forgot-password" method="POST" novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" placeholder="tu@correo.com" value="<?= old('email') ?>" required
                autocomplete="email">
            <?php if (!empty(formError('email'))): ?>
                <span class="form-error">
                    <?= formError('email') ?>
                </span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-primary">Enviar enlace de recuperación</button>

        <p class="auth-link">
            ¿Recordaste tu contraseña? <a href="/inicia-sesion">Iniciá sesión</a>
        </p>
    </form>
</section>

<?php include __DIR__ . "/../components/layouts/auth/footer-auth.php" ?>