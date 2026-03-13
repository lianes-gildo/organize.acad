<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/navbar.php'; ?>

<main class="container py-5 mt-5">
    <div id="generator-flow">
        <!-- Form Step -->
        <div id="step-form" class="card-glass p-5">
            <h2 class="fw-bold mb-4 text-info">Gere seu novo Horário</h2>
            <form id="scheduleForm">
                <div class="mb-5">
                    <label class="form-label h5 text-secondary">Nome do Horário</label>
                    <input type="text" id="schedName" class="form-control bg-dark border-secondary text-light p-3 fs-5" placeholder="Ex: Engenharia Informática 1º Ano" required>
                </div>
                
                <div id="disciplines-container">
                    <!-- First Row -->
                    <div class="discipline-row card bg-dark bg-opacity-25 border-secondary p-4 mb-4 rounded-4 position-relative">
                        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-3 d-none remove-btn" onclick="removeRow(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="small text-secondary fw-bold mb-2">Disciplina</label>
                                <input type="text" class="form-control bg-dark border-secondary text-light p-2" placeholder="Ex: Matemática I" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-secondary fw-bold mb-2">Dia da Semana</label>
                                <select class="form-select bg-dark border-secondary text-light p-2" required>
                                    <option value="">Selecione...</option>
                                    <option>Segunda</option>
                                    <option>Terça</option>
                                    <option>Quarta</option>
                                    <option>Quinta</option>
                                    <option>Sexta</option>
                                    <option>Sábado</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-secondary fw-bold mb-2">Início</label>
                                <input type="time" class="form-control bg-dark border-secondary text-light p-2" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-secondary fw-bold mb-2">Término</label>
                                <input type="time" class="form-control bg-dark border-secondary text-light p-2" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small text-secondary fw-bold mb-2">Sala (Opcional)</label>
                                <input type="text" class="form-control bg-dark border-secondary text-light p-2" placeholder="Ex: 102">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-5">
                    <button type="button" class="btn btn-outline-info rounded-pill px-4" onclick="addDiscipline()">
                        <i class="fas fa-plus me-2"></i>Adicionar Outra Disciplina
                    </button>
                    <small class="text-secondary italic">* Todos os campos (exceto Sala) são obrigatórios.</small>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary-custom py-3 fs-5 shadow-lg">
                        <i class="fas fa-magic me-2"></i>Gerar Horário Profissional
                    </button>
                </div>
            </form>
        </div>

        <!-- Animation Step -->
        <div id="step-loading" class="card-glass p-5 text-center d-none">
            <div id="loading-icon" class="mb-4">
                <i class="fas fa-cog fa-spin text-info" style="font-size: 5rem;"></i>
            </div>
            <h2 id="loading-status" class="fw-bold text-light">Analisando dados...</h2>
            <div class="progress bg-dark border border-secondary mt-4" style="height: 10px; border-radius: 5px;">
                <div id="loading-bar" class="progress-bar bg-info" style="width: 0%;"></div>
            </div>
        </div>

        <!-- Success Step -->
        <div id="step-success" class="card-glass p-5 text-center d-none">
            <div class="mb-4">
                <i class="fas fa-check-circle text-success shadow-success" style="font-size: 6rem;"></i>
            </div>
            <h2 class="fw-bold text-light">Horário Gerado com Sucesso!</h2>
            <p class="text-secondary lead">Organizamos tudo para você. Redirecionando para seus horários...</p>
        </div>
    </div>
</main>

<script>
function addDiscipline() {
    const container = document.getElementById('disciplines-container');
    const firstRow = container.children[0];
    const newRow = firstRow.cloneNode(true);
    
    // Clear inputs and show remove button
    newRow.querySelectorAll('input').forEach(i => i.value = '');
    newRow.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
    newRow.querySelector('.remove-btn').classList.remove('d-none');
    
    container.appendChild(newRow);
    gsap.from(newRow, { opacity: 0, y: 20, duration: 0.5 });
}

function removeRow(btn) {
    const row = btn.closest('.discipline-row');
    gsap.to(row, { opacity: 0, scale: 0.9, duration: 0.3, onComplete: () => row.remove() });
}

document.getElementById('scheduleForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // Immediate Name Check
    const name = document.getElementById('schedName').value;
    const checkRes = await postData('/api/check-schedule-name', { name: name });
    
    if (!checkRes.success) {
        alert(checkRes.message);
        return;
    }
    
    document.getElementById('step-form').classList.add('d-none');
    document.getElementById('step-loading').classList.remove('d-none');
    
    const statuses = [
        { text: "Estruturando grelha...", progress: 30 },
        { text: "Cruzando horários e salas...", progress: 60 },
        { text: "Aplicando segurança anti-cópia...", progress: 90 },
        { text: "Finalizando...", progress: 100 }
    ];

    let current = 0;
    const statusEl = document.getElementById('loading-status');
    const barEl = document.getElementById('loading-bar');

    const interval = setInterval(async () => {
        if (current < statuses.length) {
            statusEl.innerText = statuses[current].text;
            gsap.to(barEl, { width: statuses[current].progress + '%', duration: 1 });
            current++;
        } else {
            clearInterval(interval);
            
            // Collect Data & Validate
            const rows = [];
            const dayRows = {};
            let hasError = false;

            document.querySelectorAll('.discipline-row').forEach(row => {
                const inputs = row.querySelectorAll('input, select');
                const discipline = inputs[0].value;
                const day = inputs[1].value;
                const start = inputs[2].value;
                const end = inputs[3].value;
                const room = inputs[4].value;

                // Duration check (min 45 min)
                const startT = new Date(`2000-01-01T${start}`);
                const endT = new Date(`2000-01-01T${end}`);
                const diff = (endT - startT) / (1000 * 60);

                if (diff < 45) {
                    alert(`A aula de '${discipline}' deve ter no mínimo 45 minutos.`);
                    hasError = true;
                    return;
                }

                // Overlap check
                if (!dayRows[day]) dayRows[day] = [];
                for (let other of dayRows[day]) {
                    const oStartT = new Date(`2000-01-01T${other.start}`);
                    const oEndT = new Date(`2000-01-01T${other.end}`);
                    
                    if (startT < oEndT && oStartT < endT) {
                        alert(`Choque de horário no(a) ${day}: '${discipline}' e '${other.discipline}' sobrepõem-se.`);
                        hasError = true;
                        return;
                    }
                }
                dayRows[day].push({ discipline, start, end });

                rows.push({
                    discipline,
                    day,
                    start,
                    end,
                    room
                });
            });

            if (hasError) {
                document.getElementById('step-loading').classList.add('d-none');
                document.getElementById('step-form').classList.remove('d-none');
                return;
            }

            await postData('/api/store-schedule', {
                name: document.getElementById('schedName').value,
                rows: rows
            });
            
            document.getElementById('step-loading').classList.add('d-none');
            document.getElementById('step-success').classList.remove('d-none');

            setTimeout(() => {
                window.location.href = '/meus-horarios';
            }, 3000);
        }
    }, 1000);
});
</script>

<style>
.shadow-success { filter: drop-shadow(0 0 15px rgba(25, 135, 84, 0.4)); }
</style>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
