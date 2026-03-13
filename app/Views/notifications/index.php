<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<main class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0"><i class="fas fa-bell text-info me-2"></i>Suas Notificações</h2>
                <button class="btn btn-outline-info btn-sm rounded-pill px-3" onclick="markAllNotificationsRead()">
                    <i class="fas fa-check-double me-2"></i>Marcar tudo como lido
                </button>
            </div>

            <div id="full-notif-list">
                <!-- Notifications will be injected here via JS -->
                <div class="text-center py-5 opacity-50">
                    <div class="spinner-border text-info" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadAllNotifications();
});

async function loadAllNotifications() {
    const res = await fetch('/api/notifications');
    const data = await res.json();
    const container = document.getElementById('full-notif-list');

    if (!Array.isArray(data) || data.length === 0) {
        container.innerHTML = `
            <div class="card-glass p-5 text-center">
                <i class="fas fa-bell-slash fs-1 mb-3 opacity-25"></i>
                <h4 class="text-secondary">Nenhuma notificação encontrada</h4>
                <p class="text-secondary small">Você está em dia com suas atualizações.</p>
            </div>
        `;
        return;
    }

    container.innerHTML = data.map(n => `
        <div class="card-glass p-4 mb-3 border-0 transition-hover ${n.is_read == 0 ? 'border-start border-4 border-info bg-info bg-opacity-5' : ''}" style="cursor: pointer;" onclick="markAsRead(${n.id})">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="fw-bold mb-1 ${n.type === 'gold' ? 'text-warning' : (n.is_read == 0 ? 'text-info' : 'text-light')}">
                        ${n.title || 'Notificação'}
                    </h5>
                    <p class="text-secondary mb-0">${n.message}</p>
                </div>
                <div class="text-end">
                    <small class="text-secondary d-block mb-2">${formatFullDate(n.created_at)}</small>
                    ${n.is_read == 0 ? '<span class="badge bg-info p-1 px-2 rounded-pill" style="font-size: 0.6rem;">NOVA</span>' : ''}
                </div>
            </div>
        </div>
    `).join('');
}

async function markAllNotificationsRead() {
    const res = await postData('/api/notifications/read-all', {});
    if (res.success) {
        loadAllNotifications();
        if (typeof initNotifications === 'function') initNotifications();
    }
}

function formatFullDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('pt-MZ', { 
        day: '2-digit', 
        month: '2-digit', 
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
