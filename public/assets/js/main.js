// Custom Fetch Wrapper
async function postData(url = '', data = {}) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        return response.json();
    } catch (e) {
        return { success: false, message: e.message };
    }
}

// Global UI Initialization
document.addEventListener('DOMContentLoaded', () => {
    initMouseGlow();
    initNavbarScroll();
    initNotifications();
    initStateSync(); // Periodic global check
    initSecurity();
    initBootstrapInteractions();
    initMobileMenuHandlers();
});

// Mouse Glow Effect
function initMouseGlow() {
    let glow = document.getElementById('mouse-glow');
    if (!glow) {
        glow = document.createElement('div');
        glow.id = 'mouse-glow';
        document.body.appendChild(glow);
    }

    window.addEventListener('mousemove', (e) => {
        gsap.to(glow, {
            x: e.clientX,
            y: e.clientY,
            duration: 0.8,
            ease: "power2.out",
            opacity: 1
        });
    });
}

// Navbar Scroll Effect
function initNavbarScroll() {
    const navbar = document.querySelector('.navbar-custom');
    if (!navbar) return;

    const handleScroll = () => {
        if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Initial check
}

// Notification System
function initNotifications() {
    const badge = document.getElementById('notif-badge');
    const sine = document.getElementById('notif-sine');
    const container = document.getElementById('notif-list-items');

    if (!badge || !container) return;

    async function checkNotifs() {
        try {
            const res = await fetch('/api/notifications');
            const data = await res.json();

            if (!Array.isArray(data)) return;

            const unread = data.filter(n => n.is_read == 0).length;

            if (unread > 0) {
                badge.innerText = unread;
                badge.classList.remove('d-none');
                sine.classList.add('bell-shake');
            } else {
                badge.classList.add('d-none');
                sine.classList.remove('bell-shake');
            }

            // Populate limited list (dropdown only shows top 5)
            const displayList = data.slice(0, 5);
            if (displayList.length > 0) {
                container.innerHTML = displayList.map(n => `
                    <div class="p-3 border-bottom border-secondary border-opacity-10 notif-item ${n.is_read == 0 ? 'bg-info bg-opacity-5' : ''}" style="cursor: pointer;" onclick="markAsRead(${n.id})">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold small ${n.type === 'gold' ? 'text-warning' : 'text-info'}">${n.title || 'Notificação'}</span>
                            <small class="text-secondary" style="font-size: 0.65rem;">${formatDateTime(n.created_at)}</small>
                        </div>
                        <p class="m-0 small text-secondary" style="font-size: 0.75rem; line-height: 1.2;">${n.message}</p>
                    </div>
                `).join('');
            } else {
                container.innerHTML = `
                    <div class="p-4 text-center text-secondary small">
                        <i class="fas fa-bell-slash d-block mb-2 fs-4 opacity-25"></i>
                        Nenhuma notificação nova.
                    </div>
                `;
            }
        } catch (e) {
            console.error("Notif Error:", e);
        }
    }

    checkNotifs();
    setInterval(checkNotifs, 15000); // poll every 15s so notifications arrive without page refresh
}

async function initStateSync() {
    if (window.location.pathname === '/login' || window.location.pathname === '/register') return;

    // Track the plan seen at page load so we can detect upgrades
    let knownPlanName = null;

    async function sync() {
        try {
            const res = await fetch('/api/system/state-sync');
            const data = await res.json();

            if (!data.success) {
                if (data.action === 'logout') {
                    let url = '/login?session_ended=true';
                    if (data.reason === 'suspended') {
                        url = `/login?suspended=true&until=${encodeURIComponent(data.until)}`;
                    } else if (data.reason === 'session_conflict') {
                        url = '/login?session_conflict=true';
                    } else if (data.reason === 'banned') {
                        url = '/login?banned=true';
                    }
                    window.location.href = url;
                    return;
                }
            }

            if (data.action === 'reload') {
                window.location.reload();
                return;
            }

            // Detect plan change: if plan_name changed since page load, reload to reflect new plan
            if (data.plan_name) {
                if (knownPlanName === null) {
                    knownPlanName = data.plan_name; // First sync: record current plan
                } else if (knownPlanName !== data.plan_name) {
                    // Plan changed! Reload so the UI (badge, buttons) updates correctly
                    window.location.reload();
                    return;
                }
            }

            // Sync notifications if unread count changed
            const badge = document.getElementById('notif-badge');
            const currentCount = badge ? parseInt(badge.innerText) || 0 : 0;

            if (data.unread_notifications !== currentCount) {
                initNotifications();
            }

        } catch (e) {
            console.warn("Sync Error:", e);
        }
    }

    sync(); // immediate first sync
    setInterval(sync, 10000); // check every 10s
}

async function markAsRead(id) {
    await postData('/api/notifications/read', { id: id });
    initNotifications();
    if (window.location.pathname === '/notifications') {
        if (typeof loadAllNotifications === 'function') loadAllNotifications();
    }
}

async function markAllNotificationsRead(event) {
    if (event) event.stopPropagation();
    const res = await postData('/api/notifications/read-all', {});
    if (res.success) {
        initNotifications();
        if (window.location.pathname === '/notifications') {
            if (typeof loadAllNotifications === 'function') loadAllNotifications();
        }
    }
}

function formatDateTime(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('pt-MZ', { day: '2-digit', month: '2-digit' }) + ' ' +
        date.toLocaleTimeString('pt-MZ', { hour: '2-digit', minute: '2-digit' });
}

// Mobile Menu Enhancements
function initMobileMenuHandlers() {
    const toggler = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('.navbar-collapse');

    if (toggler && collapse) {
        toggler.addEventListener('click', () => {
            setTimeout(() => {
                const isExpanded = toggler.getAttribute('aria-expanded') === 'true' || collapse.classList.contains('show');
                toggler.innerHTML = isExpanded ? '<i class="fas fa-times"></i>' : '<span class="navbar-toggler-icon"></span>';
            }, 50);
        });

        document.addEventListener('click', (e) => {
            if (!collapse.contains(e.target) && !toggler.contains(e.target) && collapse.classList.contains('show')) {
                const bsCollapse = bootstrap.Collapse.getInstance(collapse) || new bootstrap.Collapse(collapse);
                bsCollapse.hide();
                toggler.innerHTML = '<span class="navbar-toggler-icon"></span>';
            }
        });
    }
}

// Bootstrap Interactions Fix
function initBootstrapInteractions() {
    const dropdowns = document.querySelectorAll('[data-bs-toggle="dropdown"]');
    dropdowns.forEach(el => {
        if (!bootstrap.Dropdown.getInstance(el)) {
            new bootstrap.Dropdown(el);
        }
    });

    const modals = document.querySelectorAll('[data-bs-toggle="modal"]');
    modals.forEach(el => {
        el.addEventListener('click', (e) => {
            const targetId = el.getAttribute('data-bs-target');
            const modalEl = document.querySelector(targetId);
            if (modalEl) {
                const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                modalInstance.show();
            }
        });
    });
}

// Security: Print/Screenshot Detection
function initSecurity() {
    window.addEventListener('beforeprint', () => {
        lockActiveSchedules();
    });
}

async function lockActiveSchedules() {
    const schedules = document.querySelectorAll('.schedule-card:not(.locked)');
    if (schedules.length === 0) return;

    for (const card of schedules) {
        const id = card.dataset.id;
        await postData('/api/lock-schedule', { id: id });
    }
    window.location.reload();
}
