<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<main class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 text-center mb-4">
            <div class="card-glass p-4 border-0 shadow-lg position-relative">
                <div class="profile-img-container cursor-pointer mb-3" onclick="openProfileModal()">
                    <img src="/assets/img/profiles/<?= $_SESSION['user']['photo'] ?? 'default.png' ?>" 
                         class="rounded-circle border border-3 border-info shadow-xl" 
                         width="180" height="180" id="profile-preview-main">
                    <div class="hover-overlay rounded-circle">
                        <i class="fas fa-search-plus text-white fs-3"></i>
                    </div>
                </div>
                <h3 class="fw-bold m-0"><?= $_SESSION['user']['name'] ?></h3>
                <p class="text-info small mb-4"><?= $_SESSION['user']['role'] ?></p>
                
                <form id="photo-form" class="mt-3">
                    <input type="file" id="photo-input" name="photo" class="d-none" onchange="uploadPhoto()">
                    <button type="button" class="btn btn-outline-info btn-sm rounded-pill px-4" onclick="document.getElementById('photo-input').click()">
                        <i class="fas fa-camera me-2"></i>Alterar Foto
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-6">
                <div class="card-glass p-4 border-0 mb-4 h-100">
                    <h5 class="fw-bold mb-4">Detalhes Pessoais</h5>
                    <div class="mb-3">
                        <label class="form-label text-secondary small uppercase">Nome Completo</label>
                        <input type="text" id="prof-name" class="form-control bg-dark border-secondary text-light" value="<?= $_SESSION['user']['name'] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small uppercase">Email (Não editável)</label>
                        <input type="email" class="form-control bg-dark border-secondary text-secondary" value="<?= $_SESSION['user']['email'] ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small uppercase">Telemóvel</label>
                        <input type="text" id="prof-phone" class="form-control bg-dark border-secondary text-light" value="<?= $_SESSION['user']['phone'] ?>" maxlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 9)">
                    </div>
                    <button class="btn btn-info w-100 rounded-3 mt-2" onclick="saveProfile()">Salvar Alterações</button>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card-glass p-4 border-0 h-100">
                    <h5 class="fw-bold mb-4">Segurança da Conta</h5>
                    <div class="mb-3">
                        <label class="form-label text-secondary small uppercase">Senha Atual</label>
                        <input type="password" id="old-pass" class="form-control bg-dark border-secondary text-light">
                    </div>
                    <hr class="border-secondary opacity-25">
                    <div class="mb-3">
                        <label class="form-label text-secondary small uppercase">Nova Senha</label>
                        <input type="password" id="new-pass" class="form-control bg-dark border-secondary text-light">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small uppercase">Confirmar Nova Senha</label>
                        <input type="password" id="confirm-pass" class="form-control bg-dark border-secondary text-light">
                    </div>
                    <button class="btn btn-outline-warning w-100 rounded-3" onclick="changePassword()">Atualizar Senha</button>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Profile Image Modal (Ampliação) -->
<div id="profileImageModal" class="image-modal">
    <div class="modal-header-custom">
        <button class="btn btn-link text-white fs-2 text-decoration-none" onclick="closeProfileModal()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <button class="btn btn-info rounded-pill px-4 fw-bold" onclick="document.getElementById('photo-input').click(); closeProfileModal();">
            ALTERAR
        </button>
    </div>
    <img src="/assets/img/profiles/<?= $_SESSION['user']['photo'] ?? 'default.png' ?>" id="modal-img">
</div>

<style>
.profile-img-container {
    position: relative;
    display: inline-block;
}
.hover-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(56, 189, 248, 0.2);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s;
}
.profile-img-container:hover .hover-overlay {
    opacity: 1;
}
</style>

<script>
function openProfileModal() {
    document.getElementById('profileImageModal').style.display = 'flex';
    gsap.from('#modal-img', { scale: 0.5, opacity: 0, duration: 0.5, ease: "back.out(1.7)" });
}

function closeProfileModal() {
    gsap.to('#modal-img', { 
        scale: 0.5, 
        opacity: 0, 
        duration: 0.3, 
        onComplete: () => {
            document.getElementById('profileImageModal').style.display = 'none';
        }
    });
}

async function uploadPhoto() {
    const input = document.getElementById('photo-input');
    if (!input.files.length) return;

    const formData = new FormData(document.getElementById('photo-form'));
    
    // Visual feedback
    const btn = document.querySelector('[onclick="document.getElementById(\'photo-input\').click()"]');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Carregando...'; }

    try {
        const res = await fetch('/api/profile/photo', {
            method: 'POST',
            body: formData
        });
        const result = await res.json();
        if (result.success) {
            window.location.reload();
        } else {
            alert(result.message || 'Erro ao carregar a foto. Verifique as permissões da pasta assets/img/profiles/ no servidor.');
        }
    } catch(e) {
        alert('Erro de conexão ao carregar a foto.');
    } finally {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-camera me-2"></i>Alterar Foto'; }
    }
}


async function saveProfile() {
    const data = {
        name: document.getElementById('prof-name').value,
        phone: document.getElementById('prof-phone').value
    };
    if (data.phone.length !== 9) {
        alert('O número de telefone deve ter exatamente 9 dígitos.');
        return;
    }
    const res = await postData('/api/profile/update', data);
    if (res.success) alert('Perfil atualizado com sucesso!');
}

async function changePassword() {
    const oldPass = document.getElementById('old-pass').value;
    const newPass = document.getElementById('new-pass').value;
    const confirmPass = document.getElementById('confirm-pass').value;

    if (!oldPass || !newPass || !confirmPass) {
        alert('Por favor, preencha todos os campos de senha.');
        return;
    }

    if (newPass !== confirmPass) {
        alert('A nova senha e a confirmação não coincidem.');
        return;
    }

    const data = { 
        old_password: oldPass, 
        new_password: newPass,
        confirm_password: confirmPass
    };
    
    const res = await postData('/api/profile/password', data);
    if (res.success) {
        alert('Senha atualizada com sucesso!');
        document.getElementById('old-pass').value = '';
        document.getElementById('new-pass').value = '';
        document.getElementById('confirm-pass').value = '';
    } else {
        alert(res.message || 'Erro ao atualizar senha.');
    }
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
