<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<main class="container py-5 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold m-0"><i class="fas fa-calendar-alt text-info me-2"></i>Meus Horários</h2>
            <p class="text-secondary small">Gerencie e visualize seus horários acadêmicos</p>
        </div>
        <div class="text-end">
            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2 rounded-pill">
                PLANO: <?= $plan['name'] ?> (<?= count($schedules) ?>/<?= $plan['schedule_limit'] ?>)
            </span>
            <div class="mt-2">
                <a href="/create-schedule" class="btn btn-primary-custom btn-sm">
                    <i class="fas fa-plus me-2"></i>Novo Horário
                </a>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['limit_reached'])): ?>
        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning mb-4 rounded-4 px-4 py-3">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-exclamation-triangle fs-4"></i>
                <div>
                    <strong>Limite Atingido!</strong> Você atingiu o limite do plano <?= $plan['name'] ?>. 
                    <button class="btn btn-link text-warning fw-bold p-0 border-0 text-decoration-underline ms-2" data-bs-toggle="modal" data-bs-target="#upgradeModal">Fazer Upgrade</button>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['limit_reached']); ?>
    <?php endif; ?>

    <div class="row g-4">
        <?php if (empty($schedules)): ?>
            <div class="col-12 text-center py-5">
                <div class="card-glass p-5 border-0">
                    <i class="fas fa-calendar-times fs-1 text-secondary opacity-25 mb-3"></i>
                    <h3 class="text-secondary fw-bold">Ops, sem horários gerados ainda!</h3>
                    <p class="text-secondary small">Clique em "Novo Horário" para começar a organizar sua vida acadêmica.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($schedules as $s): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card-glass h-100 schedule-card" data-id="<?= $s['id'] ?>">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h5 class="fw-bold m-0 text-truncate" style="max-width: 180px;">
                                <?= $s['name'] ?>
                                <?php if ($s['is_locked']): ?>
                                    <i class="fas fa-shield-alt text-warning ms-2" title="Protegido contra eliminação"></i>
                                <?php endif; ?>
                            </h5>
                            <small class="text-secondary"><?= date('d M, Y', strtotime($s['created_at'])) ?></small>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-link text-secondary p-0" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                                <li>
                                    <button class="dropdown-item text-danger" onclick="deleteSchedule(<?= $s['id'] ?>, <?= $s['is_locked'] ?>, '<?= $plan['name'] ?>', '<?= $_SESSION['user']['role'] ?>')">
                                        <i class="fas fa-trash me-2"></i>Apagar
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-info btn-sm rounded-pill" onclick="viewSchedule(<?= $s['id'] ?>, '<?= addslashes($s['name']) ?>', <?= htmlspecialchars($s['data']) ?>)">
                            <i class="fas fa-expand me-2"></i>Visualizar / Ampliar
                        </button>
                        <button class="btn btn-light btn-sm rounded-pill" onclick="lockAndPrintPage()">
                            <i class="fas fa-download me-2"></i>Exportar (PDF)
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<!-- Schedule Amplification Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Nome do Horário</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="schedule-capture-area">
                <!-- Watermark for Export -->
                <div class="watermark-overlay d-none d-print-block">
                    <div class="text-white opacity-25 fw-bold" style="position:absolute; bottom:15px; right: 25px; font-size: 0.8rem; z-index: 9999; letter-spacing: 1px;">
                        Organize.Acad | organize-acad.site
                    </div>
                </div>

                <div class="table-responsive p-3 bg-dark rounded-4 shadow-lg border border-secondary border-opacity-10">
                    <div id="grid-container" class="schedule-grid">
                        <div class="grid-cell grid-header">HORA</div>
                        <div class="grid-cell grid-header">SEG</div>
                        <div class="grid-cell grid-header">TER</div>
                        <div class="grid-cell grid-header">QUA</div>
                        <div class="grid-cell grid-header">QUI</div>
                        <div class="grid-cell grid-header">SEX</div>
                        <div class="grid-cell grid-header">SAB</div>
                    </div>
                </div>
                <!-- Mobile scroll hint -->
                <p class="text-secondary text-center d-block d-md-none" style="font-size:0.7rem; margin-top:8px; opacity:0.6;">
                    <i class="fas fa-hand-point-right me-1"></i>Deslize para ver o horário completo
                </p>
            </div>
            <div class="modal-footer border-0 gap-2">
                <button class="btn btn-outline-info flex-grow-1 rounded-pill py-2" onclick="exportScheduleAsImage()">
                    <i class="fas fa-camera me-2"></i>Exportar Foto
                </button>
                <button class="btn btn-info flex-grow-1 rounded-pill py-2" onclick="printCurrentSchedule()">
                    <i class="fas fa-file-pdf me-2"></i>Exportar PDF
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Upgrade Modal -->
<div class="modal fade" id="upgradeModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-body p-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Eleve seu Nível Acadêmico</h2>
                    <p class="text-secondary">Escolha o plano que melhor se adapta à sua rotina.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card-glass p-4 border-info">
                            <h4 class="fw-bold text-info">Standard</h4>
                            <p class="display-6 fw-bold">200<small class="fs-6 text-secondary"> MZN</small></p>
                            <ul class="list-unstyled text-secondary small mb-4">
                                <li><i class="fas fa-check text-info me-2"></i>Até 6 Horários</li>
                                <li><i class="fas fa-check text-info me-2"></i>Proteção de Impressão</li>
                            </ul>
                            <button class="btn btn-outline-info w-100">Selecionar</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card-glass p-4 border-warning shadow-lg">
                            <h4 class="fw-bold text-warning">Premium</h4>
                            <p class="display-6 fw-bold">600<small class="fs-6 text-secondary"> MZN</small></p>
                            <ul class="list-unstyled text-secondary small mb-4">
                                <li><i class="fas fa-check text-warning me-2"></i>Até 13 Horários</li>
                                <li><i class="fas fa-check text-warning me-2"></i>Eliminação Livre de Horários</li>
                                <li><i class="fas fa-check text-warning me-2"></i>Suporte Prioritário</li>
                            </ul>
                            <button class="btn btn-warning w-100">Selecionar Agora</button>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <p class="text-secondary m-0">Pagamento via E-Mola: <strong>87 275 2888</strong></p>
                    <p class="text-secondary m-0">Nome: <strong>Gildo Nhacula</strong></p>
                    <small class="text-muted italic">Envie o comprovativo com seu email para o nosso suporte.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentOpenScheduleId = null;

async function lockSchedule(id) {
    if (!id) return;
    await postData('/api/lock-schedule', { id: id });
}

async function deleteSchedule(id, isLocked, planName, userRole) {
    // Note: Permission check is done server-side.
    // The server always reads the current plan from the DB,
    // so even if the page was loaded with old plan data, deletion will work.
    if (confirm('Tem certeza que deseja apagar este horário?')) {
        const res = await postData('/api/delete-schedule', { id: id });
        if (res.success) {
            window.location.reload();
        } else {
            alert(res.message);
        }
    }
}

function viewSchedule(id, name, rows) {
    currentOpenScheduleId = id;
    document.getElementById('modalTitle').innerText = name;
    const container = document.getElementById('grid-container');
    
    // Auto-lock on view to prevent screenshot bypass
    lockSchedule(id);

    // Header logic: Time | Seg | Ter | Qua | Qui | Sex | Sab
    container.innerHTML = `
        <div class="grid-cell grid-header">HORA</div>
        <div class="grid-cell grid-header">SEG</div>
        <div class="grid-cell grid-header">TER</div>
        <div class="grid-cell grid-header">QUA</div>
        <div class="grid-cell grid-header">QUI</div>
        <div class="grid-cell grid-header">SEX</div>
        <div class="grid-cell grid-header">SAB</div>
    `;

    const dayKeys = ['segunda', 'terca', 'quarta', 'quinta', 'sexta', 'sabado'];

    rows.forEach(row => {
        // Time Cell (Left)
        const timeCell = document.createElement('div');
        timeCell.className = 'grid-cell grid-time fw-bold text-info';
        timeCell.style.fontSize = '0.75rem';
        timeCell.innerText = row.time;
        container.appendChild(timeCell);

        // Day Cells
        dayKeys.forEach(day => {
            const cell = document.createElement('div');
            cell.className = 'grid-cell';
            const data = row[day];
            if (data) {
                cell.innerHTML = `
                    <div class="discipline-tag p-2 rounded-3 bg-info bg-opacity-10 border border-info border-opacity-20">
                        <div class="fw-bold text-light small" style="line-height:1.1;">${data.subject}</div>
                        <div class="text-secondary mt-1" style="font-size: 0.6rem;"><i class="fas fa-map-marker-alt me-1"></i>${data.room}</div>
                    </div>
                `;
            } else {
                cell.innerHTML = '<div class="opacity-10 lh-1" style="font-size: 0.5rem;">---</div>';
            }
            container.appendChild(cell);
        });
    });

    new bootstrap.Modal('#scheduleModal').show();

    // Enable drag-to-scroll on the grid wrapper (works on both touch and mouse)
    const wrapper = document.querySelector('#schedule-capture-area .table-responsive');
    if (wrapper) {
        let isDown = false;
        let startX;
        let scrollLeft;

        wrapper.addEventListener('pointerdown', (e) => {
            isDown = true;
            wrapper.setPointerCapture(e.pointerId);
            startX = e.pageX - wrapper.offsetLeft;
            scrollLeft = wrapper.scrollLeft;
            wrapper.style.userSelect = 'none';
        });

        wrapper.addEventListener('pointerup', () => {
            isDown = false;
            wrapper.style.userSelect = '';
        });

        wrapper.addEventListener('pointermove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - wrapper.offsetLeft;
            const walk = (x - startX) * 1.5;
            wrapper.scrollLeft = scrollLeft - walk;
        });
    }
}

async function exportScheduleAsImage() {
    const area = document.getElementById('schedule-capture-area');
    const title = document.getElementById('modalTitle').innerText;
    const watermark = area.querySelector('.watermark-overlay');
    
    // Show watermark for capture
    watermark.classList.remove('d-none');
    
    // Auto-lock on export
    if (currentOpenScheduleId) lockSchedule(currentOpenScheduleId);

    // FIX: Force a stable width for capture to prevent clipping on mobile
    const originalWidth = area.style.width;
    const isMobile = window.innerWidth < 768;
    
    if (isMobile) {
        area.style.width = '1200px'; // Force desktop-like width for high-quality capture
        area.classList.add('exporting-mobile');
    }

    const canvas = await html2canvas(area, {
        backgroundColor: '#121212',
        scale: 2, 
        logging: false,
        useCORS: true,
        windowWidth: isMobile ? 1200 : window.innerWidth
    });

    if (isMobile) {
        area.style.width = originalWidth;
        area.classList.remove('exporting-mobile');
    }
    
    const image = canvas.toDataURL("image/png");
    const link = document.createElement('a');
    link.download = `Horario_${title.replace(/\s+/g, '_')}.png`;
    link.href = image;
    link.click();
    
    // Hide watermark after
    watermark.classList.add('d-none');
}

function printCurrentSchedule() {
    if (currentOpenScheduleId) lockSchedule(currentOpenScheduleId);
    window.print();
}

async function lockAndPrintPage() {
    const cardIds = Array.from(document.querySelectorAll('.schedule-card')).map(c => c.dataset.id);
    for(let id of cardIds) {
        await lockSchedule(id);
    }
    window.print();
}

// Global print listener to lock all schedules if user uses Ctrl+P
window.addEventListener('beforeprint', () => {
    if (currentOpenScheduleId) {
        lockSchedule(currentOpenScheduleId);
    } else {
        // Global print attempt: protect all active schedules
        document.querySelectorAll('.schedule-card').forEach(card => {
            lockSchedule(card.dataset.id);
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
