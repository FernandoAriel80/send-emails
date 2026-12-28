<?php include __DIR__ . "/../components/layouts/auth/head-auth.php" ?>

<?= view('components/partials/brand') ?>
<div class="card__icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
        stroke-linejoin="round">
        <rect x="3" y="5" width="18" height="14" rx="2" />
        <path d="m3 7 9 6 9-6" />
    </svg>
</div>

<h1 class="card__title">Revisá tu correo</h1>

<p class="card__text">
    Te enviamos un correo a
    <strong class="card__email">
        <?= e($email) ?>
    </strong>
    con un enlace para validar tu cuenta.
</p>

<p class="card__text card__text--muted">
    Si no lo ves en unos minutos, revisá la carpeta de spam o basura.
    También podés pedir que te lo enviemos de nuevo.
</p>

<form method="POST" action="/ree-send-email" class="auth-form">
    <?= csrf_field() ?>
    <input type="hidden" name="email" value="<?= e($email) ?>">
    <button type="submit" class="btn btn--primary">
        Reenviar correo de verificación
    </button>
</form>

<a class="card__link" href="/inicia-sesion">
    Volver al inicio de sesión
</a>

</div>

<?php include __DIR__ . "/../components/layouts/auth/footer-auth.php" ?>