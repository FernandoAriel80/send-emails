</section>
</div>
</div>


<!-- <script>
    (() => {
        // Tabs del menú lateral
        const tabs = document.querySelectorAll('[data-profile-tab]');
        const panels = document.querySelectorAll('[data-profile-panel]');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-profile-tab');

                tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
                panels.forEach((p) => {
                    p.hidden = p.getAttribute('data-profile-panel') !== target;
                });
            });
        });
    })();
</script>
 -->
<?php include __DIR__ . "/../components/layouts/footer.php" ?>