<?php include __DIR__ . "/../components/layouts/auth/head-auth.php" ?>

<section class="auth-card">
    <?= view('components/partials/brand') ?>
    <header class="auth-header">
        <h1>Crear cuenta</h1>
        <p>Completa tus datos para registrarte</p>
    </header>
    <form class="auth-form" action="/registrarse" method="POST" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" placeholder="Tu nombre completo" value="<?= old('name') ?>"
                required>

            <?php if ((formError('name') != '')): ?>
                <span class="form-error">
                    <?= formError('name') ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" placeholder="tu@correo.com" value="<?= old('email') ?>"
                required>
            <?php if (!empty(formError('email'))): ?>
                <span class="form-error">
                    <?= formError('email') ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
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

        <div class="cloudflare-content">
            <div class="cf-turnstile" style="margin-top: 10px;"
                data-sitekey="<?= getenv('RE_CAPTCHA_CLOUDFLARE_PUBLIC_KEY') ?>" data-action="subscribe"></div>
            <?php if (!empty(formError('cf-turnstile-response'))): ?>
                <span class="form-error">
                    <?= formError('cf-turnstile-response') ?>
                </span>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn-primary">Registrarme</button>

        <p class="auth-link">
            ¿Ya tienes cuenta? <a href="/inicia-sesion">Inicia sesión</a>
        </p>
    </form>
</section>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<script>
    document.getElementById('show_password').addEventListener('change', function () {
        const type = this.checked ? 'text' : 'password';
        document.getElementById('password').type = type;
        document.getElementById('password_confirmed').type = type;
    });
</script>
<?php include __DIR__ . "/../components/layouts/auth/footer-auth.php" ?>