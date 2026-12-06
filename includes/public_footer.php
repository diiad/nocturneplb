</main>
<footer class="site-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <span>© <?= date('Y') ?> <?= htmlspecialchars($site['nom']) ?></span>
            <?php require_once __DIR__ . '/legal.php'; if (mentions_legales_pretes($site)): ?>
                <a href="mentions-legales" class="lien-legal"><?= htmlspecialchars(t('footer.mentions')) ?></a>
            <?php endif; ?>
            <a href="conditions" class="lien-legal"><?= htmlspecialchars(t('footer.conditions')) ?></a>
            <a href="confidentialite" class="lien-legal"><?= htmlspecialchars(t('footer.confidentialite')) ?></a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="mailto:<?= htmlspecialchars($site['email']) ?>" aria-label="Email"><i class="bi bi-envelope"></i></a>
            <?php foreach ($site['reseaux'] as $icone => [$libelle, $url]): ?>
                <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener" aria-label="<?= htmlspecialchars($libelle) ?>">
                    <i class="bi bi-<?= htmlspecialchars($icone) ?>"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</footer>
<script>
    // Apparition des blocs au scroll
    (function () {
        // Chaque élément (image, texte) est déclenché quand SA colonne entre à l'écran :
        // sur mobile, image et texte sont empilés, le texte arrive donc plus tard que l'image.
        // On regarde la colonne parente, pas l'élément lui-même, décalé hors écran tant qu'il n'est pas visible.
        var elements = Array.prototype.slice.call(document.querySelectorAll('.glisse'));
        if (!elements.length) return;

        function lancer(el) {
            var img = el.querySelector('img');
            // Attendre que la photo soit chargée, sinon elle glisse vide et apparaît déjà en place
            if (img && !img.complete) {
                var fait = false;
                var go = function () { if (!fait) { fait = true; el.classList.add('visible'); } };
                img.addEventListener('load', go, { once: true });
                img.addEventListener('error', go, { once: true });
                setTimeout(go, 2500);
            } else {
                el.classList.add('visible');
            }
        }
        function verifier() {
            var h = window.innerHeight;
            elements = elements.filter(function (el) {
                var r = el.parentElement.getBoundingClientRect();
                if (r.bottom < 0) { // déjà au-dessus (page rechargée plus bas) : affiché sans animation
                    el.style.transition = 'none';
                    el.classList.add('visible');
                    return false;
                }
                if (r.top < h * 0.88) { lancer(el); return false; }
                return true;
            });
            if (!elements.length) {
                window.removeEventListener('scroll', verifier);
                window.removeEventListener('resize', verifier);
            }
        }
        window.addEventListener('scroll', verifier, { passive: true });
        window.addEventListener('resize', verifier);
        window.addEventListener('load', verifier);
        verifier();
    })();
    (function () {
        var nav = document.querySelector('.site-nav');
        var menu = document.getElementById('menuSite');
        if (!nav) return;
        function maj() { nav.classList.toggle('defile', window.scrollY > 10); }
        window.addEventListener('scroll', maj, { passive: true });
        maj();
        if (menu) {
            menu.addEventListener('show.bs.collapse', function () { nav.classList.add('menu-ouvert'); });
            menu.addEventListener('hidden.bs.collapse', function () { nav.classList.remove('menu-ouvert'); });
            // Fermer le panneau en touchant ailleurs
            document.addEventListener('click', function (e) {
                if (menu.classList.contains('show') && !nav.contains(e.target)) {
                    bootstrap.Collapse.getOrCreateInstance(menu).hide();
                }
            });
        }
    })();
</script>
</body>
</html>
