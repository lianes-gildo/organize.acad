<?php require_once __DIR__ . '/layout/header.php'; ?>
<?php require_once __DIR__ . '/layout/navbar.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero-section container perspective-container">
        <div class="hero-glow"></div>
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0" id="hero-text">
                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill mb-3 border border-info border-opacity-25" style="letter-spacing: 1px;">VERSÃO 2.0 LANÇADA</span>
                <h1 class="display-3 display-lg-2 fw-bold mb-4" style="line-height: 1.1;">
                    Domine seu <br class="d-none d-lg-block">
                    <span class="text-info" id="typing-text">Semestre</span><span class="typing-cursor"></span>
                </h1>
                <p class="lead text-secondary mb-4 mb-lg-5 pe-lg-5">
                    A primeira plataforma moçambicana de inteligência acadêmica. Gere horários complexos em segundos, otimize seus estudos e nunca mais perca uma aula importante.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/register" class="btn btn-primary-custom btn-lg shadow-lg">Começar Gratuitamente</a>
                    <a href="/about" class="btn btn-outline-light btn-lg px-4 border-secondary rounded-4 hover-lift">Explorar Recursos</a>
                </div>
                <div class="mt-5 d-flex align-items-center gap-4 text-secondary">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-users text-info"></i>
                        <span class="small fw-bold">1,000+ Estudantes</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-star text-warning"></i>
                        <span class="small fw-bold">4.9/5 Avaliação</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="perspective-element" id="hero-card-3d">
                    <div class="card-glass shadow-2xl p-0 border-0 overflow-hidden" style="transform: rotateY(-15deg) rotateX(10deg); box-shadow: 0 50px 100px rgba(0,0,0,0.5);">
                        <div class="bg-dark p-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-danger" style="width: 12px; height: 12px;"></div>
                            <div class="rounded-circle bg-warning" style="width: 12px; height: 12px;"></div>
                            <div class="rounded-circle bg-success" style="width: 12px; height: 12px;"></div>
                            <span class="small text-secondary ms-2 opacity-50">preview_horario_v2.pdf</span>
                        </div>
                        <img src="https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?auto=format&fit=crop&q=80&w=1200" class="img-fluid opacity-80" alt="Dashboard Preview">
                        <div class="p-4 bg-glass border-top border-secondary border-opacity-10">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="m-0 fw-bold">Engenharia Informática</h5>
                                    <small class="text-info">UEM - 2024</small>
                                </div>
                                <div class="badge bg-success bg-opacity-10 text-success">PRONTO PARA IMPRIMIR</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-dark bg-opacity-25 border-y border-secondary border-opacity-10">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold text-info counter" data-target="5000">0</h2>
                    <p class="text-secondary small text-uppercase fw-bold">Horários Gerados</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold text-info counter" data-target="1500">0</h2>
                    <p class="text-secondary small text-uppercase fw-bold">Usuários Ativos</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold text-info counter" data-target="50">0</h2>
                    <p class="text-secondary small text-uppercase fw-bold">Universidades</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold text-info counter" data-target="100">0</h2>
                    <p class="text-secondary small text-uppercase fw-bold">Satisfação %</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bento Grid Features -->
    <section class="container py-5 mt-5">
        <div class="text-center mb-5" id="features-header">
            <h2 class="display-5 fw-bold mb-3">Tudo o que você precisa</h2>
            <p class="text-secondary mx-auto" style="max-width: 600px;">Uma ferramenta completa, desenhada por quem entende a rotina acadêmica moçambicana.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-8">
                <div class="card-glass h-100 p-5 reveal-card">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <i class="fas fa-magic text-info mb-4 fs-1"></i>
                            <h3 class="fw-bold">Inteligência de Geração</h3>
                            <p class="text-secondary lead">Nosso algoritmo organiza suas disciplinas, intervalos e salas de forma lógica, evitando conflitos de horários e sobreposição de aulas.</p>
                            <ul class="list-unstyled text-secondary mt-4">
                                <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Detecção de conflitos</li>
                                <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Otimização de janelas (furos)</li>
                                <li><i class="fas fa-check text-info me-2"></i> Suporte a aulas híbridas</li>
                            </ul>
                        </div>
                        <div class="col-md-5 d-none d-md-block">
                            <img src="https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&q=80&w=800" class="img-fluid rounded-4 shadow-lg" alt="Magic Generation">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-glass h-100 reveal-card bg-gradient-dark">
                    <i class="fas fa-file-export text-warning mb-4 fs-1"></i>
                    <h3 class="fw-bold">Exportação Premium</h3>
                    <p class="text-secondary">Exporte em PDF de alta qualidade ou imagem para usar como fundo de tela ou imprimir.</p>
                    <div class="mt-4 p-3 bg-dark bg-opacity-50 rounded-3 border border-secondary border-opacity-25">
                        <i class="fas fa-lock text-danger me-2"></i><small class="text-secondary">Segurança: Bloqueio automático anti-pirataria.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-glass h-100 reveal-card">
                    <i class="fas fa-mobile-alt text-info mb-4 fs-1"></i>
                    <h3 class="fw-bold">Mobile First</h3>
                    <p class="text-secondary">Consulte seu horário no corredor da faculdade, no chapa ou em casa sem precisar de um computador.</p>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card-glass h-100 reveal-card">
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <i class="fas fa-shield-circle-check text-success fs-1"></i>
                        <h3 class="fw-bold m-0">Segurança de Dados Moçambicana</h3>
                    </div>
                    <p class="text-secondary lead">Protegemos suas informações acadêmicas com criptografia de ponta e servidores seguros. Seus dados, sua privacidade.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Carousel -->
    <section class="container py-5 mt-5">
        <h2 class="text-center fw-bold mb-5">O que dizem os estudantes</h2>
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="card-glass text-center mx-auto" style="max-width: 600px;">
                        <p class="fs-5 text-secondary italic">"Antes eu passava horas no Excel tentando organizar meu semestre. Com o Organize.Acad, fiz tudo em 2 minutos. Sensacional!"</p>
                        <h5 class="fw-bold mt-4 text-info">Sérgio Mabunda</h5>
                        <small class="text-secondary">Estudante de Direito, UEM</small>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card-glass text-center mx-auto" style="max-width: 600px;">
                        <p class="fs-5 text-secondary italic">"O design é incrível e as animações dão um toque muito profissional. Recomendo para todos os meus colegas."</p>
                        <h5 class="fw-bold mt-4 text-info">Anabela Chifungo</h5>
                        <small class="text-secondary">Engenharia Química, ISCTEM</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="container py-5 mt-lg-5 mb-5">
        <div class="card-glass bg-info bg-opacity-10 border-info border-opacity-25 p-4 p-md-5 text-center">
            <h2 class="display-6 fw-bold mb-4">Pronto para organizar sua vida acadêmica?</h2>
            <p class="text-secondary lead mb-4 mb-lg-5 mx-auto" style="max-width: 700px;">Junte-se a milhares de estudantes que já transformaram sua rotina. É gratuito para começar.</p>
            <a href="/register" class="btn btn-primary-custom btn-lg px-5 py-3 fs-5">Criar Meu Primeiro Horário</a>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Typing Animation
    const words = ["Semestre", "Futuro", "Tempo", "Estudo", "Sucesso"];
    let wordIndex = 0;
    const typingEl = document.getElementById('typing-text');

    function type() {
        if (!typingEl) return;
        gsap.to(typingEl, {
            duration: 1.5,
            text: words[wordIndex],
            ease: "none",
            onComplete: () => {
                setTimeout(erase, 2000);
            }
        });
    }

    function erase() {
        if (!typingEl) return;
        gsap.to(typingEl, {
            duration: 1,
            text: "",
            ease: "none",
            onComplete: () => {
                wordIndex = (wordIndex + 1) % words.length;
                type();
            }
        });
    }
    type();

    // 2. 3D Interaction for Hero Card
    const heroCard = document.getElementById('hero-card-3d');
    const container = document.querySelector('.hero-section');
    
    if (container && heroCard) {
        container.addEventListener('mousemove', (e) => {
            const xAxis = (window.innerWidth / 2 - e.pageX) / 40;
            const yAxis = (window.innerHeight / 2 - e.pageY) / 40;
            gsap.to(heroCard, {
                rotateY: xAxis,
                rotateX: yAxis,
                duration: 0.5,
                ease: "power2.out"
            });
        });
    }

    // 3. Counter Animation
    const counters = document.querySelectorAll('.counter');
    const animateCounters = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const data = { val: 0 };
            gsap.to(data, {
                val: target,
                duration: 2,
                scrollTrigger: counter,
                onUpdate: () => {
                    counter.innerText = Math.floor(data.val) + (target === 100 ? '%' : '+');
                }
            });
        });
    };
    animateCounters();

    // 4. Reveal Cards on Scroll
    gsap.utils.toArray('.reveal-card').forEach(card => {
        gsap.from(card, {
            y: 50,
            opacity: 0,
            duration: 1,
            scrollTrigger: {
                trigger: card,
                start: "top 85%",
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
