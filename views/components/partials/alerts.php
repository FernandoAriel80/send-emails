<?php
$alerts = [
    'success' => ['type' => 'success', 'icon' => 'check', 'label' => 'Éxito'],
    'error' => ['type' => 'error', 'icon' => 'x', 'label' => 'Error'],
    'warning' => ['type' => 'warning', 'icon' => 'alert', 'label' => 'Advertencia'],
    'info' => ['type' => 'info', 'icon' => 'info', 'label' => 'Información'],
];

$hasAny = false;
foreach ($alerts as $key => $a) {
    if (message($key) !== '') {
        $hasAny = true;
        break;
    }
}
?>

<?php if ($hasAny): ?>
    <div class="alerts-stack" aria-live="polite">
        <?php foreach ($alerts as $key => $a): ?>
            <?php $msg = message($key); ?>
            <?php if ($msg !== ''): ?>
                <div class="alert alert--<?= $a['type'] ?>" role="alert">

                    <div class="alert__content">
                        <span class="sr-only">
                            <?= $a['label'] ?>:
                        </span>
                        <p class="alert__message">
                            <?= $msg ?>
                        </p>
                    </div>

                    <button type="button" class="alert__close" aria-label="Cerrar alerta" onclick="this.closest('.alert').remove()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>