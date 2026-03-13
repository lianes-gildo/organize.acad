<?php require_once __DIR__ . '/layout/header.php'; ?>
<?php require_once __DIR__ . '/layout/navbar.php'; ?>

<main class="container py-5 mt-5">
    <!-- About Hero -->
    <div class="row align-items-center mb-5 py-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h1 class="display-3 fw-bold mb-4">Nossa <span class="text-info">Jornada</span></h1>
            <p class="lead text-secondary mb-4">
                O Organize.Acad não é apenas uma ferramenta; é um movimento para transformar a educação em Moçambique através da tecnologia.
            </p>
            <p class="text-secondary mb-5">
                Fundado em 2024, nascemos da frustração de ver estudantes perdendo tempo precioso com tarefas administrativas manuais. Acreditamos que o tempo de um estudante deve ser investido em conhecimento, não em formatação de planilhas.
            </p>
            <div class="d-flex align-items-center gap-3">
                <div class="p-3 bg-info bg-opacity-10 rounded-4 border border-info border-opacity-10">
                    <h4 class="fw-bold m-0">100%</h4>
                    <small class="text-secondary">Nacional</small>
                </div>
                <div class="p-3 bg-success bg-opacity-10 rounded-4 border border-success border-opacity-10">
                    <h4 class="fw-bold m-0">24/7</h4>
                    <small class="text-secondary">Disponível</small>
                </div>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <div class="perspective-container">
                <div class="card-glass d-inline-block p-4 scale-up perspective-element shadow-2xl" id="about-img-3d">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=1200" class="img-fluid rounded-4 shadow-lg mb-4" alt="Team Work">
                    <h2 class="h4 fw-bold">Compromisso com o Futuro</h2>
                    <p class="text-secondary small m-0">Inovação feita por moçambicanos para o mundo.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Bento -->
    <div class="row g-4 mb-5 pb-5">
        <div class="col-md-4">
            <div class="card-glass reveal-about h-100 border-info border-opacity-10">
                <div class="mb-4">
                    <i class="fas fa-eye text-info fs-1"></i>
                </div>
                <h3 class="fw-bold">Visão</h3>
                <p class="text-secondary">Ser a espinha dorsal tecnológica de todas as instituições de ensino em Moçambique, simplificando a vida de cada estudante do Rovuma ao Maputo.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-glass reveal-about h-100 border-success border-opacity-10">
                <div class="mb-4">
                    <i class="fas fa-bullseye text-success fs-1"></i>
                </div>
                <h3 class="fw-bold">Missão</h3>
                <p class="text-secondary">Desenvolver soluções digitais acessíveis e poderosas que removam barreiras burocráticas no percurso acadêmico.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-glass reveal-about h-100 border-warning border-opacity-10">
                <div class="mb-4">
                    <i class="fas fa-heart text-warning fs-1"></i>
                </div>
                <h3 class="fw-bold">Valores</h3>
                <p class="text-secondary">Ética, Excelência Técnica, Segurança de Dados e Paixão pela Educação Transformadora.</p>
            </div>
        </div>
    </div>

    <!-- History Timeline -->
    <section class="py-5 mb-5 mt-5">
        <h2 class="text-center fw-bold mb-5">Nossa História</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="timeline-container position-relative">
                    <div class="timeline-line position-absolute start-50 translate-middle-x bg-secondary bg-opacity-25 h-100" style="width: 2px; top: 0;"></div>
                    
                    <!-- Event 1 -->
                    <div class="timeline-item mb-5 position-relative">
                        <div class="timeline-dot position-absolute start-50 translate-middle bg-info rounded-circle" style="width: 15px; height: 15px; z-index: 2;"></div>
                        <div class="row align-items-center">
                            <div class="col-6 text-end pe-4">
                                <h4 class="fw-bold text-info">Janeiro 2024</h4>
                                <p class="text-secondary">A ideia nasce de um projeto universitário focado em eficiência.</p>
                            </div>
                            <div class="col-6 ps-4"></div>
                        </div>
                    </div>

                    <!-- Event 2 -->
                    <div class="timeline-item mb-5 position-relative">
                        <div class="timeline-dot position-absolute start-50 translate-middle bg-success rounded-circle" style="width: 15px; height: 15px; z-index: 2;"></div>
                        <div class="row align-items-center">
                            <div class="col-6 text-end pe-4"></div>
                            <div class="col-6 ps-4">
                                <h4 class="fw-bold text-success">Junho 2024</h4>
                                <p class="text-secondary">Lançamento da primeira versão beta com 100 usuários de teste.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Event 3 -->
                    <div class="timeline-item mb-5 position-relative">
                        <div class="timeline-dot position-absolute start-50 translate-middle bg-warning rounded-circle" style="width: 15px; height: 15px; z-index: 2;"></div>
                        <div class="row align-items-center">
                            <div class="col-6 text-end pe-4">
                                <h4 class="fw-bold text-warning">Hoje</h4>
                                <p class="text-secondary">Expandindo para todo o país com novas funcionalidades de IA.</p>
                            </div>
                            <div class="col-6 ps-4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="mt-5 py-5">
        <h2 class="text-center fw-bold mb-5">Dúvidas Frequentes</h2>
        <div class="accordion accordion-flush bg-transparent" id="faqAccordion">
            <div class="accordion-item bg-transparent border-secondary text-light">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-light fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        <i class="fas fa-question-circle text-info me-3"></i> O Organize.Acad é seguro?
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        Absolutamente. Utilizamos criptografia SSL para todas as comunicações e seguimos os padrões internacionais de proteção de dados. Seus horários e informações pessoais estão seguros conosco.
                    </div>
                </div>
            </div>
            <div class="accordion-item bg-transparent border-secondary text-light">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-light fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                        <i class="fas fa-gift text-info me-3"></i> Posso usar no meu telemóvel?
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        Sim! O site é 100% responsivo e funciona perfeitamente em qualquer dispositivo móvel, sem a necessidade de instalar aplicações pesadas.
                    </div>
                </div>
            </div>
            <div class="accordion-item bg-transparent border-secondary text-light">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-light fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                        <i class="fas fa-money-bill-wave text-info me-3"></i> Quais são os métodos de pagamento?
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">
                        Aceitamos pagamentos via M-Pesa (872752888). O processo é manual para garantir transparência e suporte direto através do nosso WhatsApp.
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.accordion-button:after { filter: invert(1); }
.accordion-button:not(.collapsed) { background-color: rgba(56, 189, 248, 0.1); color: var(--accent); }
.timeline-dot { box-shadow: 0 0 10px currentColor; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 3D Image interaction
    const img3d = document.getElementById('about-img-3d');
    document.addEventListener('mousemove', (e) => {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 50;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 50;
        gsap.to(img3d, { rotateY: xAxis, rotateX: yAxis, duration: 0.5 });
    });

    // Reveal animations
    gsap.utils.toArray('.reveal-about').forEach((el, i) => {
        gsap.from(el, {
            y: 50,
            opacity: 0,
            duration: 1,
            delay: i * 0.2,
            scrollTrigger: el
        });
    });

    gsap.from(".timeline-item", {
        x: (i) => i % 2 === 0 ? -100 : 100,
        opacity: 0,
        stagger: 0.3,
        duration: 1,
        scrollTrigger: ".timeline-container"
    });
});
</script>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
