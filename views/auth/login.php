<?php include __DIR__ . "/../components/layouts/auth/head-auth.php" ?>

<section class="auth-card">

    <?= view('components/partials/brand') ?>

    <header class="auth-header">
        <h1>Bienvenido de nuevo</h1>
        <p>Inicia sesión para continuar</p>
    </header>

    <form class="auth-form" action="/inicia-sesion" method="POST" novalidate>
        <?= csrf_field() ?>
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
            <input type="password" id="password" name="password" placeholder="••••••••" value="<?= old('password') ?>"
                required minlength="8">
            <?php if (!empty(formError('password'))): ?>
                <span class="form-error">
                    <?= formError('password') ?>
                </span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="show_password">
                <input type="checkbox" id="show_password"> Mostrar contraseñas
            </label>
        </div>

        <div class="form-options">
            <!-- <label class="checkbox-label">
                <input type="checkbox" name="remember">
                <span>Recordarme</span>
            </label> -->
            <a href="/olvide-mi-contrasena" class="forgot-link">¿Olvidaste tu contraseña?</a>
        </div>

        <button type="submit" class="btn-primary">Iniciar sesión</button>

        <p class="auth-link">
            ¿No tienes cuenta? <a href="/registrarse">Regístrate</a>
        </p>
    </form>
</section>

<script>
    document.getElementById('show_password').addEventListener('change', function () {
        const type = this.checked ? 'text' : 'password';
        document.getElementById('password').type = type;
    });
</script>
<?php include __DIR__ . "/../components/layouts/auth/footer-auth.php" ?>