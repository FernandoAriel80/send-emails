</div>
</main>
<script>
    /* (() => {
        const REENABLE_MS = 15000;

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!form.classList.contains('auth-form')) return;

            // Si ya se envió, bloquear
            if (form.dataset.submitted === 'true') {
                e.preventDefault();
                return;
            }

            const btn = form.querySelector('button[type="submit"]');
            if (!btn) return;

            form.dataset.submitted = 'true';
            btn.disabled = true;
            btn.classList.add('is-loading');

            // Guardar texto original y poner el de carga
            btn.dataset.originalText = btn.textContent.trim();
            const loadingText = form.dataset.loadingText || 'Enviando...';
            btn.textContent = loadingText;

            // Rehabilitar si en X segundos no hubo navegación
            setTimeout(() => {
                if (!document.body.contains(form)) return; // ya navegó
                form.dataset.submitted = 'false';
                btn.disabled = false;
                btn.classList.remove('is-loading');
                btn.textContent = btn.dataset.originalText;
            }, REENABLE_MS);
        }, true); // useCapture: true para interceptar antes que otros handlers
    })(); */

</script>

<script src="<?= asset('js/components/alert.js') ?>" type="module"></script>

</body>

</html>