<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Cambodia Tourism Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">

    @yield('head')
    <script>
        (function () {
            const theme = localStorage.getItem('adminTheme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
            if (localStorage.getItem('adminSidebarCollapsed') === '1' && window.innerWidth >= 992) {
                document.documentElement.classList.add('sidebar-collapsed-init');
            }
        })();
    </script>
</head>
<body>
    <div class="admin-accent-bar"></div>

    <!-- Sidebar -->
    <div class="admin-sidebar d-flex flex-column" id="adminSidebar">
        <div class="sidebar-logo">
            <button type="button" class="sidebar-toggle-btn d-none d-lg-flex" id="sidebarCollapseToggle" title="Zoom out sidebar" aria-label="Toggle sidebar">
                <i class="bi bi-arrows-angle-contract" id="sidebarToggleIcon"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                <div class="brand-icon">
                    <img src="{{ asset('images/angkor-wat-logo.svg') }}" alt="Angkor Wat" class="brand-logo-img">
                </div>
                <div class="brand-wrap">
                    <div class="brand">Kingdom of Wonder</div>
                    <div class="brand-tagline">Cambodia Tourism Admin</div>
                </div>
            </a>
        </div>

        <div class="sidebar-region-badge">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Managing travel across Cambodia</span>
        </div>

        <div class="flex-grow-1 pt-1">
            <div class="nav-header">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard">
                <span class="nav-icon-wrap nav-icon-wrap--gold"><i class="bi bi-speedometer2"></i></span>
                <span>Dashboard</span>
            </a>

            <div class="nav-header">Management</div>
            <a href="{{ route('admin.management') }}" class="nav-link {{ request()->routeIs('admin.management') ? 'active' : '' }}" title="Overview">
                <span class="nav-icon-wrap nav-icon-wrap--blue"><i class="bi bi-grid-1x2"></i></span>
                <span>Overview</span>
            </a>
            <a href="{{ route('admin.destinations') }}" class="nav-link {{ request()->routeIs('admin.destinations') ? 'active' : '' }}" title="Destinations">
                <span class="nav-icon-wrap nav-icon-wrap--gold"><i class="bi bi-geo-alt"></i></span>
                <span>Destinations</span>
            </a>
            <a href="{{ route('admin.hotels') }}" class="nav-link {{ request()->routeIs('admin.hotels') ? 'active' : '' }}" title="Hotels">
                <span class="nav-icon-wrap nav-icon-wrap--red"><i class="bi bi-building"></i></span>
                <span>Hotels</span>
            </a>
            <a href="{{ route('admin.tours') }}" class="nav-link {{ request()->routeIs('admin.tours') ? 'active' : '' }}" title="Tour Packages">
                <span class="nav-icon-wrap nav-icon-wrap--teal"><i class="bi bi-airplane"></i></span>
                <span>Tour Packages</span>
            </a>
            <a href="{{ route('admin.restaurants') }}" class="nav-link {{ request()->routeIs('admin.restaurants') ? 'active' : '' }}" title="Restaurants">
                <span class="nav-icon-wrap nav-icon-wrap--orange"><i class="bi bi-cup-straw"></i></span>
                <span>Restaurants</span>
            </a>

            <div class="nav-header">Operations</div>
            <a href="{{ route('admin.bookings') }}" class="nav-link {{ request()->routeIs('admin.bookings') ? 'active' : '' }}" title="Bookings">
                <span class="nav-icon-wrap nav-icon-wrap--green"><i class="bi bi-journal-check"></i></span>
                <span>Bookings</span>
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" title="Users &amp; Roles">
                <span class="nav-icon-wrap nav-icon-wrap--purple"><i class="bi bi-people"></i></span>
                <span>Users &amp; Roles</span>
            </a>

            <div class="nav-header">Insights</div>
            <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" title="Reports &amp; Analytics">
                <span class="nav-icon-wrap nav-icon-wrap--blue"><i class="bi bi-bar-chart"></i></span>
                <span>Reports &amp; Analytics</span>
            </a>

            <div class="nav-header">Account</div>
            <a href="{{ route('admin.profile') }}" class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}" title="My Profile">
                <span class="nav-icon-wrap nav-icon-wrap--gold"><i class="bi bi-person-gear"></i></span>
                <span>My Profile</span>
            </a>
        </div>

        <div class="sidebar-deco d-none d-lg-block">
            <img src="{{ asset('images/angkor-wat-logo.svg') }}" alt="">
        </div>

        <div class="sidebar-user">
            <div class="d-flex align-items-center">
                <div class="sidebar-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-grow-1 user-info" style="min-width:0">
                    <div class="small fw-semibold text-truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div style="font-size:10px;opacity:0.6">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2"
                  data-confirm
                  data-confirm-title="Logout"
                  data-confirm-message="Are you sure you want to sign out of the admin panel?"
                  data-confirm-type="warning"
                  data-confirm-btn="Yes, Logout">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100 logout-btn" style="font-size:0.8rem" title="Logout">
                    <i class="bi bi-box-arrow-right me-1"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-outline-secondary d-lg-none me-2" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary d-none d-lg-inline-flex me-2" id="sidebarCollapseTopbar" title="Toggle sidebar">
                    <i class="bi bi-arrows-angle-contract" id="sidebarTopbarIcon"></i>
                </button>
                <div>
                    <div class="topbar-label">Travel Command Center</div>
                    <div class="topbar-sub d-none d-md-block">Kingdom of Wonder · Cambodia Tourism Platform</div>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <div class="topbar-status d-none d-md-flex">
                    <span class="pulse-dot"></span> Platform Live
                </div>
                <div class="theme-toggle d-none d-sm-flex" role="group" aria-label="Theme mode">
                    <button type="button" class="theme-toggle-btn" id="themeLight" title="Light mode" aria-label="Light mode">
                        <i class="bi bi-sun-fill"></i>
                    </button>
                    <button type="button" class="theme-toggle-btn" id="themeDark" title="Dark mode" aria-label="Dark mode">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                </div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-view-site me-2 d-none d-md-inline">
                    <i class="bi bi-house me-1"></i> View Site
                </a>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name ?? 'Admin' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.profile') }}">My Profile (Admin)</a></li>
                        <li><a class="dropdown-item" href="{{ route('user.profile') }}">User Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}"
                                  data-confirm
                                  data-confirm-title="Logout"
                                  data-confirm-message="Are you sure you want to sign out?"
                                  data-confirm-type="warning"
                                  data-confirm-btn="Yes, Logout">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="admin-content">

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    @if(session('success'))
    <div class="admin-success-overlay" id="adminSuccessToast">
        <div class="admin-success-toast">
            <button type="button" class="admin-success-toast-check" aria-label="Success">
                <i class="bi bi-check-lg"></i>
            </button>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <!-- Confirmation Modal (single step) -->
    <div class="modal" id="adminConfirmModal" tabindex="-1" aria-labelledby="adminConfirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content admin-confirm-modal">
                <div class="modal-header border-0 pb-0">
                    <div class="admin-confirm-icon" id="adminConfirmIcon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <h5 class="modal-title fw-bold mb-2" id="adminConfirmTitle">Are you sure?</h5>
                    <p class="text-muted mb-0" id="adminConfirmMessage">This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0 pt-0 gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn" id="adminConfirmOk">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('adminSidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const collapseToggle = document.getElementById('sidebarCollapseToggle');
        const collapseTopbar = document.getElementById('sidebarCollapseTopbar');
        const toggleIcon = document.getElementById('sidebarToggleIcon');
        const topbarIcon = document.getElementById('sidebarTopbarIcon');
        const themeLight = document.getElementById('themeLight');
        const themeDark = document.getElementById('themeDark');
        const SIDEBAR_STATE_KEY = 'adminSidebarCollapsed';
        const THEME_KEY = 'adminTheme';

        function setSidebarCollapsed(collapsed) {
            if (!sidebar) return;
            sidebar.classList.toggle('collapsed', collapsed);
            document.body.classList.toggle('sidebar-collapsed', collapsed);
            const iconClass = collapsed ? 'bi-arrows-angle-expand' : 'bi-arrows-angle-contract';
            const title = collapsed ? 'Expand sidebar' : 'Zoom out sidebar';
            [toggleIcon, topbarIcon].forEach(icon => { if (icon) icon.className = 'bi ' + iconClass; });
            [collapseToggle, collapseTopbar].forEach(btn => { if (btn) btn.title = title; });
            if (window.innerWidth >= 992) {
                localStorage.setItem(SIDEBAR_STATE_KEY, collapsed ? '1' : '0');
            }
        }

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem(THEME_KEY, theme);
            if (themeLight) themeLight.classList.toggle('active', theme === 'light');
            if (themeDark) themeDark.classList.toggle('active', theme === 'dark');
        }

        function toggleSidebarCollapse() {
            setSidebarCollapsed(!sidebar.classList.contains('collapsed'));
        }

        setTheme(localStorage.getItem(THEME_KEY) || 'light');

        if (localStorage.getItem(SIDEBAR_STATE_KEY) === '1') {
            setSidebarCollapsed(true);
        }
        document.documentElement.classList.remove('sidebar-collapsed-init');

        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => sidebar.classList.toggle('show'));
            document.addEventListener('click', (e) => {
                if (window.innerWidth < 992 && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            });
        }

        [collapseToggle, collapseTopbar].forEach(btn => {
            if (btn) btn.addEventListener('click', toggleSidebarCollapse);
        });

        if (themeLight) themeLight.addEventListener('click', () => setTheme('light'));
        if (themeDark) themeDark.addEventListener('click', () => setTheme('dark'));

        window.addEventListener('resize', () => {
            if (window.innerWidth < 992) {
                sidebar.classList.remove('collapsed');
                document.body.classList.remove('sidebar-collapsed');
            } else if (localStorage.getItem(SIDEBAR_STATE_KEY) === '1') {
                setSidebarCollapsed(true);
            }
        });

        /* ── Success checkmark toast (fast) ── */
        (function () {
            const toast = document.getElementById('adminSuccessToast');
            if (!toast) return;

            function dismissToast() {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 150);
            }

            toast.classList.add('show');
            toast.addEventListener('click', dismissToast);
            setTimeout(dismissToast, 1400);
        })();

        /* ── Confirmation Alert (single step) ── */
        (function () {
            const modalEl = document.getElementById('adminConfirmModal');
            if (!modalEl) return;

            const modal = new bootstrap.Modal(modalEl);
            const titleEl = document.getElementById('adminConfirmTitle');
            const messageEl = document.getElementById('adminConfirmMessage');
            const iconEl = document.getElementById('adminConfirmIcon');
            const okBtn = document.getElementById('adminConfirmOk');
            let pendingAction = null;

            const typeConfig = {
                danger:  { icon: 'bi-trash3', btnClass: 'btn-accent-red', btnText: 'Yes, Delete' },
                warning: { icon: 'bi-box-arrow-right', btnClass: 'btn-accent-gold', btnText: 'Yes, Logout' },
                success: { icon: 'bi-check-circle', btnClass: 'btn-accent-green', btnText: 'Yes, Confirm' },
                info:    { icon: 'bi-info-circle', btnClass: 'btn-accent-blue', btnText: 'Yes, Update' },
            };

            function showConfirm(opts) {
                const type = typeConfig[opts.type] || typeConfig.danger;
                titleEl.textContent = opts.title || 'Are you sure?';
                messageEl.textContent = opts.message || 'This action cannot be undone.';
                iconEl.className = 'admin-confirm-icon admin-confirm-icon--' + (opts.type || 'danger');
                iconEl.innerHTML = '<i class="bi ' + type.icon + '"></i>';
                okBtn.className = 'btn ' + type.btnClass;
                okBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i>' + (opts.btnText || type.btnText);
                pendingAction = opts.onConfirm;
                modal.show();
            }

            okBtn.addEventListener('click', () => {
                const action = pendingAction;
                pendingAction = null;
                okBtn.disabled = true;
                okBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';
                modal.hide();
                if (typeof action === 'function') action();
            });

            modalEl.addEventListener('show.bs.modal', () => {
                okBtn.disabled = false;
            });

            modalEl.addEventListener('hidden.bs.modal', () => { pendingAction = null; });

            document.querySelectorAll('form[data-confirm]').forEach(form => {
                form.addEventListener('submit', e => {
                    e.preventDefault();
                    showConfirm({
                        title: form.dataset.confirmTitle || 'Are you sure?',
                        message: form.dataset.confirmMessage || 'This action cannot be undone.',
                        type: form.dataset.confirmType || 'danger',
                        btnText: form.dataset.confirmBtn,
                        onConfirm: () => {
                            form.removeAttribute('data-confirm');
                            form.submit();
                        },
                    });
                });
            });

            document.querySelectorAll('select[data-confirm-change]').forEach(select => {
                let prevValue = select.value;
                select.addEventListener('focus', () => { prevValue = select.value; });
                select.addEventListener('change', () => {
                    const form = select.closest('form');
                    const newValue = select.value;
                    const newValText = select.options[select.selectedIndex].text;
                    select.value = prevValue;
                    showConfirm({
                        title: select.dataset.confirmTitle || 'Update Status',
                        message: (select.dataset.confirmMessage || 'Change to "{value}"?').replace('{value}', newValText),
                        type: select.dataset.confirmType || 'info',
                        btnText: select.dataset.confirmBtn || 'Yes, Update',
                        onConfirm: () => {
                            select.value = newValue;
                            form.submit();
                        },
                    });
                });
            });
        })();
    </script>

    @yield('scripts')
</body>
</html>