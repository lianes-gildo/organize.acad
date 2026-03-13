<?php $activePage = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="/">
            <i class="fas fa-graduation-cap text-info me-2"></i>Organize<span class="text-info">.Acad</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === '/' ? 'active' : '' ?>" href="/">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === '/about' ? 'active' : '' ?>" href="/about">Sobre</a>
                </li>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'User'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === '/meus-horarios' ? 'active' : '' ?>" href="/meus-horarios">Meus Horários</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === '/dashboard' ? 'active' : '' ?>" href="/dashboard">Dashboard</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <?php if (!isset($_SESSION['user'])): ?>
                    <a href="/login" class="nav-link d-inline <?= $activePage === '/login' ? 'active' : '' ?>">Entrar</a>
                    <a href="/register" class="btn btn-primary-custom">Cadastrar</a>
                <?php else: ?>
                    <div class="dropdown me-3">
                        <div class="position-relative cursor-pointer" id="notif-trigger" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell fs-5 text-secondary" id="notif-sine"></i>
                            <span class="position-absolute notif-badge bg-danger rounded-circle d-none" id="notif-badge">0</span>
                        </div>
                        <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow-lg border-secondary p-0" style="width: 320px; max-height: 400px; overflow-y: auto;" id="notif-list-container">
                            <div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center">
                                <h6 class="m-0 fw-bold">Notificações</h6>
                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1" style="font-size: 0.7rem;">RECENTES</span>
                            </div>
                            <div id="notif-list-items">
                                <!-- Notifications will be injected here -->
                                <div class="p-4 text-center text-secondary small">
                                    <i class="fas fa-bell-slash d-block mb-2 fs-4 opacity-25"></i>
                                    Nenhuma notificação nova.
                                </div>
                            </div>
                            <div class="p-2 border-top border-secondary bg-dark bg-opacity-50 d-flex gap-2">
                                <a href="/notifications" class="btn btn-dark btn-sm w-100 border-secondary rounded-2 small shadow-none">Ver tudo</a>
                                <button class="btn btn-info btn-sm w-100 rounded-2 small shadow-none" onclick="markAllNotificationsRead(event)">Lidas</button>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <div class="d-flex align-items-center gap-2 cursor-pointer dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="/assets/img/profiles/<?= $_SESSION['user']['photo'] ?? 'default.png' ?>" class="rounded-circle border border-secondary" width="35" height="35" alt="Profile">
                            <span class="d-none d-md-inline fw-semibold"><?= explode(' ', $_SESSION['user']['name'])[0] ?></span>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow-lg border-secondary rounded-3 p-2">
                            <li><a class="dropdown-item rounded-2 <?= $activePage === '/profile' ? 'active' : '' ?>" href="/profile"><i class="fas fa-user-circle me-2"></i>Perfil</a></li>
                            <?php if ($_SESSION['user']['role'] !== 'User'): ?>
                                <li><a class="dropdown-item rounded-2 <?= $activePage === '/dashboard' ? 'active' : '' ?>" href="/dashboard"><i class="fas fa-tachometer-alt me-2"></i>Painel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li><a class="dropdown-item rounded-2 text-danger" href="/logout"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
