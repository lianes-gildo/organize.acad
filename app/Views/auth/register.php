<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<main class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-glass p-4">
                <h2 class="text-center fw-bold mb-4">Crie sua Conta Free</h2>
                <form id="registerForm">
                    <div class="mb-3">
                        <label class="form-label text-secondary">Nome Completo</label>
                        <input type="text" class="form-control bg-dark border-secondary text-light p-3 rounded-3" name="name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary">Email</label>
                            <input type="email" class="form-control bg-dark border-secondary text-light p-3 rounded-3" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary">Telefone (MZ)</label>
                            <input type="text" class="form-control bg-dark border-secondary text-light p-3 rounded-3" 
                                   name="phone" placeholder="841234567" 
                                   maxlength="9" minlength="9" pattern="\d{9}"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary">Senha</label>
                            <input type="password" class="form-control bg-dark border-secondary text-light p-3 rounded-3" name="password" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-secondary">Confirmar Senha</label>
                            <input type="password" class="form-control bg-dark border-secondary text-light p-3 rounded-3" name="confirm_password" required>
                        </div>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input bg-dark border-secondary" id="terms" required>
                        <label class="form-check-label text-secondary" for="terms">Aceito os termos e condições</label>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-3 fs-5 mb-3">Cadastrar</button>
                    <p class="text-center text-secondary">Já tem uma conta? <a href="/login" class="text-info text-decoration-none">Entrar</a></p>
                </form>
                <div id="regMsg" class="mt-3 text-center"></div>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = Object.fromEntries(new FormData(e.target));
    const msg = document.getElementById('regMsg');
    
    msg.innerHTML = '<i class="fas fa-spinner fa-spin text-info"></i> Processando seu registro...';
    
    const result = await postData('/api/register', formData);
    
    if (result.success) {
        msg.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Conta criada! Redirecionando...</span>';
        setTimeout(() => window.location.href = result.redirect, 1000);
    } else {
        msg.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle"></i> ${result.message}</span>`;
    }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
