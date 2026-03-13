<footer class="footer-custom py-5 mt-5">
    <div class="container text-center">
        <div class="mb-4">
            <h3 class="fw-bold"><i class="fas fa-graduation-cap text-info me-2"></i>Organize<span class="text-info">.Acad</span></h3>
            <p class="text-secondary small mx-auto" style="max-width: 500px;">
                A solução completa para organização acadêmica em Moçambique. Gestão de horários inteligente, segura e rápida.
            </p>
        </div>
        <div class="d-flex justify-content-center gap-4 mb-4 fs-4 text-secondary">
            <a href="#" class="text-secondary hover-info"><i class="fab fa-facebook"></i></a>
            <a href="#" class="text-secondary hover-info"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-secondary hover-info"><i class="fab fa-whatsapp"></i></a>
        </div>
        <hr class="border-secondary opacity-10 mb-4">
        <p class="text-secondary small">&copy; <?= date('Y') ?> Organize.Acad. Todos os direitos reservados.</p>
    </div>
</footer>

<style>
.footer-custom {
    background: rgba(15, 23, 42, 0.95);
    border-top: 1px solid var(--glass-border);
}
.hover-info { transition: color 0.3s; }
.hover-info:hover { color: var(--accent) !important; }
</style>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/TextPlugin.min.js"></script>
<script src="/assets/js/main.js"></script>

<?php if (isset($_SESSION['user'])): ?>
<script>
// ── Heartbeat: update last_seen every 30s ──
(function() {
    function sendHeartbeat() {
        fetch('/api/system/heartbeat', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: '{}'
        }).catch(() => {});
    }
    sendHeartbeat(); // immediate on load
    setInterval(sendHeartbeat, 20000); // every 20s

    // When user comes back to this tab, immediately send heartbeat
    // so online status updates instantly without waiting 30s
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            sendHeartbeat();
        }
    });

    // ── Beacon Logout: ONLY when browser/tab is actually closed ──
    // DO NOT use visibilitychange:hidden — it fires on every tab switch
    // and would incorrectly mark user offline.
    // pagehide with persisted=false is the correct signal for actual close.
    let isNavigating = false;

    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (link && link.href && !link.href.startsWith('javascript')) {
            isNavigating = true;
        }
    });
    document.addEventListener('submit', () => { isNavigating = true; });

    window.addEventListener('pagehide', (e) => {
        if (!e.persisted && !isNavigating) {
            // True close: destroy session and mark offline
            navigator.sendBeacon('/api/system/beacon-logout');
        }
    });
})();
</script>
<?php endif; ?>
</body>
</html>

