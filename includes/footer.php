<?php if (($halamanAktif ?? '') === 'admin'): ?>
    </main>
</div>
<?php else: ?>
</main>
<?php endif; ?>
<footer class="footer">
    <div class="wrap footer-inner">
        <span>Sistem Pakar Diagnosis Gangguan Jaringan WiFi</span>
        <span>Metode Certainty Factor &middot; <?= date('Y') ?></span>
    </div>
</footer>
<script>
function toggleNav(btn) {
    var nav = document.getElementById('mainNav');
    var open = nav.classList.toggle('terbuka');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
}
if (window.lucide) {
    lucide.createIcons();
}
</script>
</body>
</html>
