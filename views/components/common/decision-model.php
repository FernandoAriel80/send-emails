<?php


/* $id = $options['id'] ?? 'modal';
$title = $options['title'] ?? '¿Estás seguro?';
$text = $options['text'] ?? '';
$confirm = $options['confirm'] ?? 'Sí, continuar';
$cancel = $options['cancel'] ?? 'No, cancelar';
$variant = $options['variant'] ?? 'primary'; // primary | danger

$confirmClass = $variant === 'danger' ? 'btn btn--danger' : 'btn btn--primary'; */

?>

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

        <?php if ($text !== ''): ?>
            <div class="modal__body">
                <p class="modal__text">
                    <?= e($text) ?>
                </p>
            </div>
        <?php endif; ?>

        <footer class="modal__footer">
            <button type="button" class="btn btn--ghost" data-modal-close>
                <?= e($cancel) ?>
            </button>

            <button type="submit" class="<?= $variant === 'danger' ? 'btn btn--danger' : 'btn btn--primary' ?>">
                <?= e($confirm) ?>
            </button>
        </footer>
    </div>
</div>

<script>
    (() => {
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

        document.addEventListener('click', (e) => {
            const opener = e.target.closest('[data-modal-target]');
            if (opener) {
                e.preventDefault();
                const id = opener.getAttribute('data-modal-target');
                openModal(document.getElementById(id));
                return;
            }

            const closer = e.target.closest('[data-modal-close]');
            if (closer) {
                e.preventDefault();
                closeModal(closer.closest('.modal'));
                return;
            }

            // Click en overlay
            if (e.target.classList.contains('modal__overlay')) {
                closeModal(e.target.closest('.modal'));
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal:not([hidden])').forEach(closeModal);
            }
        });
    })();
</script>