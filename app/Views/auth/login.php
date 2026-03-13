<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<main class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card-glass p-4 mt-5">
                <h2 class="text-center fw-bold mb-4">Bem-vindo de Volta</h2>
                
                <?php if (isset($_GET['suspended'])): ?>
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-4 py-3 mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Esta conta foi suspensa até <?= date('d/m/Y H:i', strtotime($_GET['until'])) ?>.
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['session_conflict'])): ?>
                    <div class="alert border-0 bg-warning bg-opacity-10 text-warning rounded-4 py-3 mb-4">
                        <i class="fas fa-shield-alt me-2"></i>
                        <strong>Sessão terminada por segurança.</strong><br>
                        <small>A sua conta foi acedida noutro dispositivo ou browser. Só é permitida uma sessão activa de cada vez.</small>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['banned'])): ?>
                    <div class="alert border-0 bg-danger bg-opacity-15 text-danger rounded-4 py-3 mb-4">
                        <i class="fas fa-ban me-2 fs-5"></i>
                        <strong>Conta banida.</strong><br>
                        <small>A sua conta foi removida e banida por tempo determinado. Contacte o suporte para mais informações.</small>
                    </div>
                <?php endif; ?>

                <form id="loginForm">
                    <div class="mb-3">
                        <label class="form-label text-secondary">Email</label>
                        <input type="email" class="form-control bg-dark border-secondary text-light p-3 rounded-3" name="email" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-secondary">Senha</label>
                        <input type="password" class="form-control bg-dark border-secondary text-light p-3 rounded-3" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-3 fs-5 mb-3">Entrar</button>
                    <p class="text-center text-secondary">Ainda não tem conta? <a href="/register" class="text-info text-decoration-none">Cadastre-se</a></p>
                </form>
                <div id="loginMsg" class="mt-3 text-center"></div>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = Object.fromEntries(new FormData(e.target));
    const msg = document.getElementById('loginMsg');
    
    msg.innerHTML = '<i class="fas fa-spinner fa-spin text-info"></i> Autenticando...';
    
    const result = await postData('/api/login', formData);
    
    if (result.success) {
        msg.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Sucesso! Redirecionando...</span>';
        setTimeout(() => window.location.href = result.redirect, 1000);
    } else {
        msg.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle"></i> ${result.message}</span>`;
    }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
