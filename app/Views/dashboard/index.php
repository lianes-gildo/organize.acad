<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<main class="container-fluid py-5 mt-5 px-lg-5">
    <!-- Tab Navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="fw-bold m-0 text-info"><i class="fas fa-tachometer-alt me-2"></i>Painel de Controle</h2>
        <div class="nav nav-pills gap-2" id="adminTabs" role="tablist">
            <button class="nav-link active rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#tab-stats">Estatísticas</button>
            <button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#tab-users">Usuários</button>
            <button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#tab-blacklist">Lista Negra</button>
            <button class="nav-link bg-info bg-opacity-10 text-info rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#notifModal"><i class="fas fa-paper-plane me-2"></i>Enviar Notificação</button>
        </div>
    </div>

    <div class="tab-content" id="pills-tabContent">
        <!-- Stats Tab -->
        <div class="tab-pane fade show active" id="tab-stats">
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card-glass border-info border-opacity-10 text-center p-4">
                        <h6 class="text-secondary text-uppercase mb-3">Total de Usuários</h6>
                        <h2 class="display-5 fw-bold text-info"><?= $stats['total_users'] ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-glass border-warning border-opacity-10 text-center p-4">
                        <h6 class="text-secondary text-uppercase mb-3">Total de Administradores</h6>
                        <h2 class="display-5 fw-bold text-warning"><?= $stats['total_admins'] ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-glass border-danger border-opacity-10 text-center p-4">
                        <h6 class="text-secondary text-uppercase mb-3">Banidos / Blacklist</h6>
                        <h2 class="display-5 fw-bold text-danger"><?= $stats['total_blacklist'] ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-glass border-success border-opacity-10 text-center p-4">
                        <h6 class="text-secondary text-uppercase mb-3">Horários Totais</h6>
                        <h2 class="display-5 fw-bold text-success"><?= $stats['total_schedules'] ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Tab -->
        <div class="tab-pane fade" id="tab-users">
            <div class="card-glass p-4 border-0 shadow">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle">
                        <thead class="text-secondary">
                            <tr>
                                <th>Informação</th>
                                <th>Cargo</th>
                                <th>Plano</th>
                                <th>Status</th>
                                <th><i class="fas fa-circle text-success me-1" style="font-size:0.6rem;"></i>Online</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody">
                            <?php foreach ($users as $user): ?>
                            <tr id="user-row-<?= $user['id'] ?>">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="/assets/img/profiles/<?= $user['photo'] ?>" class="rounded-circle" width="45" height="45">
                                        <div>
                                            <div class="fw-bold"><?= $user['name'] ?></div>
                                            <small class="text-secondary"><?= $user['email'] ?> • <?= $user['phone'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm bg-dark text-light border-secondary w-auto" 
                                            onchange="updateRole(<?= $user['id'] ?>, this.value)" 
                                            <?= ($_SESSION['user']['role'] !== 'Master' && $user['role_name'] === 'Admin') || $user['role_name'] === 'Master' ? 'disabled' : '' ?>>
                                        <option value="1" <?= $user['role_id'] == 1 ? 'selected' : '' ?>>User</option>
                                        <option value="2" <?= $user['role_id'] == 2 ? 'selected' : '' ?>>Admin</option>
                                        <?php if ($user['role_id'] == 3): ?><option value="3" selected>Master</option><?php endif; ?>
                                    </select>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info rounded-pill" onclick="openPlanModal(<?= $user['id'] ?>, <?= $user['plan_id'] ?? 1 ?>)">
                                        <?= $user['plan_name'] ?? 'Free' ?> <i class="fas fa-edit ms-1"></i>
                                    </button>
                                </td>
                                <td>
                                    <?php if ($user['status'] === 'suspended'): ?>
                                        <span class="badge bg-warning text-dark">Suspenso até <?= date('d/m/y H:i', strtotime($user['suspension_until'])) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Ativo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="online-dot" id="dot-<?= $user['id'] ?>" 
                                          title="Verificando..." 
                                          style="display:inline-block; width:10px; height:10px; border-radius:50%; background:#6c757d; transition:background 0.5s;">
                                    </span>
                                </td>
                                <td>
                                    <?php if ($user['role_name'] !== 'Master' && !($user['role_name'] === 'Admin' && $_SESSION['user']['role'] !== 'Master')): ?>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-info" onclick="openEditModal(<?= htmlspecialchars(json_encode($user)) ?>)"><i class="fas fa-edit"></i></button>
                                        <?php if ($user['status'] === 'suspended'): ?>
                                            <button class="btn btn-sm btn-success" onclick="reactivateUser(<?= $user['id'] ?>)"><i class="fas fa-play me-1"></i> Reativar</button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-warning" onclick="openSuspendModal(<?= $user['id'] ?>)"><i class="fas fa-pause"></i></button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(<?= $user['id'] ?>)"><i class="fas fa-trash"></i></button>
                                    </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Blacklist Tab -->
        <div class="tab-pane fade" id="tab-blacklist">
            <div class="card-glass p-4 border-0">
                <h4 class="fw-bold mb-4 text-danger">Gerir Lista Negra</h4>
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>Contato</th>
                                <th>Banido Até</th>
                                <th>Motivo</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody id="blacklistTableBody">
                            <?php foreach ($blacklist as $item): ?>
                            <tr id="blacklist-row-<?= $item['id'] ?>">
                                <td><?= $item['email'] ?><br><small class="text-secondary"><?= $item['phone'] ?></small></td>
                                <td><span class="text-danger fw-bold"><?= date('d/m/Y', strtotime($item['sanction_until'])) ?></span></td>
                                <td><?= $item['reason'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success" onclick="removeFromBlacklist(<?= $item['id'] ?>)">Remover</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modals -->
<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary text-light">
                <h5 class="modal-title">Editar Usuário</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-light">
                <input type="hidden" id="edit-user-id">
                <div class="mb-3">
                    <label class="form-label text-secondary">Nome Completo</label>
                    <input type="text" id="edit-user-name" class="form-control bg-dark text-light border-secondary">
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Telemóvel</label>
                    <input type="text" id="edit-user-phone" class="form-control bg-dark text-light border-secondary">
                </div>
                <?php if ($_SESSION['user']['role'] === 'Master'): ?>
                <div class="mb-3">
                    <label class="form-label text-secondary">Email <span class="badge bg-warning text-dark ms-1" style="font-size:0.65rem;">Somente Master</span></label>
                    <input type="email" id="edit-user-email" class="form-control bg-dark text-light border-secondary">
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer border-secondary">
                <button class="btn btn-info px-4" onclick="saveUser()">Salvar Alterações</button>
            </div>
        </div>
    </div>
</div>

<!-- Plan Modal -->
<div class="modal fade" id="planModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary text-light">
                <h5 class="modal-title">Atualizar Plano</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-light">
                <input type="hidden" id="plan-user-id">
                <div class="mb-3">
                    <label class="form-label text-secondary">Escolha o Plano</label>
                    <select id="plan-selection" class="form-select bg-dark text-light border-secondary">
                        <?php foreach ($plans as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['name'] ?> (MZN <?= $p['price'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button class="btn btn-info px-4" onclick="confirmPlanUpdate()">Atualizar Agora</button>
            </div>
        </div>
    </div>
</div>

<!-- Suspension Modal -->
<div class="modal fade" id="suspendModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary text-light">
                <h5 class="modal-title text-warning">Suspender Usuário</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="suspend-user-id">
                <div class="mb-3">
                    <label class="form-label text-secondary">Duração da Suspensão</label>
                    <select id="suspend-duration" class="form-select bg-dark text-light border-secondary">
                        <option value="+1 week">1 Semana</option>
                        <option value="+1 month">1 Mês</option>
                        <option value="+3 months">3 Meses</option>
                        <option value="+6 months">6 Meses</option>
                        <option value="+9 months">9 Meses</option>
                        <option value="+1 year">1 Ano</option>
                        <option value="+3 years">3 Anos</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button class="btn btn-warning" onclick="confirmSuspension()">Confirmar Suspensão</button>
            </div>
        </div>
    </div>
</div>

<!-- Notification Modal -->
<div class="modal fade" id="notifModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary text-light">
                <h5 class="modal-title">Nova Notificação</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-light">
                <div class="mb-3">
                    <label class="form-label text-secondary">Título</label>
                    <input type="text" id="notif-title" class="form-control bg-dark text-light border-secondary" placeholder="Assunto importante">
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary"></label>
                    <textarea id="notif-message" class="form-control bg-dark text-light border-secondary" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Tipo</label>
                    <select id="notif-type" class="form-select bg-dark text-light border-secondary">
                        <option value="normal">Normal (Azul)</option>
                        <option value="gold">Especial (Gold)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Destinatário</label>
                    <select id="notif-user" class="form-select bg-dark text-light border-secondary">
                        <option value="">Todos os Usuários</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>"><?= $u['name'] ?> (<?= explode('@', $u['email'])[0] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button class="btn btn-info px-4" onclick="sendNotification()">Enviar Agora</button>
            </div>
        </div>
    </div>
</div>

<script>
function showToast(title, message, type = 'info') {
    const msg = document.createElement('div');
    msg.className = `p-3 mb-3 rounded-3 text-center text-white bg-${type} animate__animated animate__fadeInDown`;
    msg.style.position = 'fixed';
    msg.style.top = '80px';
    msg.style.left = '50%';
    msg.style.transform = 'translateX(-50%)';
    msg.style.zIndex = '9999';
    msg.style.minWidth = '300px';
    msg.style.boxShadow = '0 10px 30px rgba(0,0,0,0.5)';
    msg.innerHTML = `<strong>${title}:</strong> ${message}`;
    document.body.appendChild(msg);
    setTimeout(() => {
        msg.classList.replace('animate__fadeInDown', 'animate__fadeOutUp');
        setTimeout(() => msg.remove(), 500);
    }, 4000);
}

async function updateRole(userId, roleId) {
    const res = await postData('/api/admin/update-role', { user_id: userId, role_id: roleId });
    if (res.success) showToast('Sucesso', 'Cargo atualizado com sucesso!', 'success');
}

function openEditModal(user) {
    document.getElementById('edit-user-id').value = user.id;
    document.getElementById('edit-user-name').value = user.name;
    document.getElementById('edit-user-phone').value = user.phone;
    const emailField = document.getElementById('edit-user-email');
    if (emailField) emailField.value = user.email;
    bootstrap.Modal.getOrCreateInstance('#editUserModal').show();
}

async function saveUser() {
    const userId = document.getElementById('edit-user-id').value;
    const name = document.getElementById('edit-user-name').value;
    const phone = document.getElementById('edit-user-phone').value;
    const emailField = document.getElementById('edit-user-email');
    const email = emailField ? emailField.value : null;
    
    const payload = { user_id: userId, name, phone };
    if (email) payload.email = email;

    const res = await postData('/api/admin/update-user', payload);
    if (res.success) {
        const row = document.getElementById(`user-row-${userId}`);
        if (row) {
            row.querySelector('.fw-bold').innerText = name;
            const small = row.querySelector('small.text-secondary');
            if (small) {
                const parts = small.innerText.split('•');
                small.innerText = (email || parts[0].trim()) + ' • ' + phone;
            }
        }
        bootstrap.Modal.getInstance('#editUserModal').hide();
        showToast('Atualizado', 'Dados do usuário atualizados.', 'success');
    } else {
        showToast('Erro', res.message || 'Erro ao atualizar.', 'danger');
    }
}

function openPlanModal(userId, planId) {
    document.getElementById('plan-user-id').value = userId;
    document.getElementById('plan-selection').value = planId;
    bootstrap.Modal.getOrCreateInstance('#planModal').show();
}

async function confirmPlanUpdate() {
    const userId = document.getElementById('plan-user-id').value;
    const planId = document.getElementById('plan-selection').value;
    const planName = document.querySelector(`#plan-selection option[value="${planId}"]`).innerText.split('(')[0].trim();

    const res = await postData('/api/admin/update-plan', { user_id: userId, plan_id: planId });
    if (res.success) {
        const btn = document.querySelector(`#user-row-${userId} button[onclick*="openPlanModal"]`);
        if (btn) btn.innerHTML = `${planName} <i class="fas fa-edit ms-1"></i>`;
        bootstrap.Modal.getInstance('#planModal').hide();
        showToast('Sucesso', 'Plano atualizado!', 'success');
    }
}

function openSuspendModal(id) {
    document.getElementById('suspend-user-id').value = id;
    bootstrap.Modal.getOrCreateInstance('#suspendModal').show();
}

async function confirmSuspension() {
    const userId = document.getElementById('suspend-user-id').value;
    const duration = document.getElementById('suspend-duration').value;
    const res = await postData('/api/admin/suspend', { user_id: userId, duration: duration });
    
    if (res.success) {
        const row = document.getElementById(`user-row-${userId}`);
        if (row) {
            const statusCell = row.cells[3];
            statusCell.innerHTML = `<span class="badge bg-warning text-dark">Suspenso</span>`;
            
            const btnContainer = row.querySelector('.btn-group');
            if (btnContainer) {
                const suspendBtn = btnContainer.querySelector('button[onclick*="openSuspendModal"]');
                if (suspendBtn) {
                    suspendBtn.className = 'btn btn-sm btn-success';
                    suspendBtn.innerHTML = '<i class="fas fa-play me-1"></i>';
                    suspendBtn.title = 'Reativar';
                    suspendBtn.onclick = () => reactivateUser(userId);
                }
            }
        }
        bootstrap.Modal.getInstance('#suspendModal').hide();
        showToast('Bloqueado', 'Usuário suspenso com sucesso.', 'warning');
    }
}

async function reactivateUser(id) {
    const res = await postData('/api/admin/reactivate', { user_id: id });
    if (res.success) {
        const row = document.getElementById(`user-row-${id}`);
        if (row) {
            row.cells[3].innerHTML = `<span class="badge bg-success">Ativo</span>`;
            const actionBtn = row.querySelector('.btn-success');
            if (actionBtn) {
                actionBtn.className = 'btn btn-sm btn-outline-warning';
                actionBtn.innerHTML = '<i class="fas fa-pause"></i>';
                actionBtn.onclick = () => openSuspendModal(id);
            }
        }
        showToast('Reativado', 'Conta do usuário está ativa novamente.', 'success');
    }
}

async function deleteUser(id) {
    if (confirm('Tem certeza? O usuário será movido para a Blacklist.')) {
        const res = await postData('/api/admin/delete-user', { user_id: id });
        if (res.success) {
            document.getElementById(`user-row-${id}`).remove();
            showToast('Apagado', 'Usuário movido para a Blacklist.', 'danger');
        }
    }
}

async function removeFromBlacklist(id) {
    if (confirm('Deseja remover este usuário da lista negra?')) {
        const res = await postData('/api/admin/remove-blacklist', { id: id });
        if (res.success) {
            document.getElementById(`blacklist-row-${id}`).remove();
            showToast('Removido', 'Pendente de Blacklist removido.', 'success');
        }
    }
}

async function sendNotification() {
    const title = document.getElementById('notif-title').value;
    const message = document.getElementById('notif-message').value;
    if (!title || !message) { showToast('Erro', 'Preencha todos os campos.', 'danger'); return; }

    const res = await postData('/api/notifications/send', {
        title, message, 
        type: document.getElementById('notif-type').value,
        user_id: document.getElementById('notif-user').value
    });
    
    if (res.success) {
        bootstrap.Modal.getInstance('#notifModal').hide();
        showToast('Enviado', 'Notificação enviada!', 'info');
    }
}

// ── Online Status Polling ──
async function pollOnlineStatus() {
    try {
        const res = await fetch('/api/system/user-status');
        if (!res.ok) return;
        const data = await res.json();
        if (!data.success) return;
        for (const [userId, isOnline] of Object.entries(data.statuses)) {
            const dot = document.getElementById(`dot-${userId}`);
            if (!dot) continue;
            dot.style.background = isOnline ? '#22c55e' : '#ef4444';
            dot.title = isOnline ? 'Online agora' : 'Offline';
        }
    } catch(e) {}
}

pollOnlineStatus();              // immediate on load
setInterval(pollOnlineStatus, 10000); // refresh every 10s (near real-time)
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
