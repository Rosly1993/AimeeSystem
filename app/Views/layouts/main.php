<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> — AimeeSystem</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #800000;
            --brand-hover: #630000;
            --brand-light: #9E1B1B;
            --brand-tint: rgba(128, 0, 0, 0.08);
            --brand-tint-strong: rgba(128, 0, 0, 0.14);
            --brand-border: rgba(128, 0, 0, 0.24);

            --accent: #F59E0B;
            --accent-hover: #D97706;
            --accent-tint: rgba(245, 158, 11, 0.14);
            --accent-border: rgba(245, 158, 11, 0.35);

            --ink-primary: #09090B;
            --ink-secondary: #52525B;
            --ink-muted: #A1A1AA;
            --bg-canvas: #FAFAFA;
            --bg-surface: #FFFFFF;
            --border-hairline: #E4E4E7;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--ink-primary);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            letter-spacing: -0.01em;
            overflow-x: hidden;
        }

        /* Responsive Sidebar Navigation */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: sticky;
            top: 0;
            background: var(--bg-surface);
            border-right: 1px solid var(--border-hairline);
            padding: 1.25rem 0.9rem;
            z-index: 1045;
            flex-shrink: 0;
            overflow-y: auto;
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(9, 9, 11, 0.45);
            backdrop-filter: blur(2px);
            z-index: 1040;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                transform: translateX(-100%);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ink-primary);
            padding: 0.25rem 0.5rem;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, #800000 0%, #A51C1C 100%);
            border-bottom: 2px solid var(--accent);
            color: #FDE68A;
            display: grid;
            place-items: center;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(128, 0, 0, 0.22);
        }

        .brand-title {
            font-weight: 700;
            font-size: 1.08rem;
            letter-spacing: -0.03em;
        }

        .nav-group-label {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ink-muted);
            padding: 0 0.75rem;
            margin: 1.25rem 0 0.45rem;
        }

        .sidebar .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            color: var(--ink-secondary);
            font-size: 0.86rem;
            font-weight: 500;
            padding: 0.58rem 0.75rem;
            border-radius: 8px;
            margin-bottom: 2px;
            transition: all 0.16s ease;
        }

        .sidebar .nav-link i {
            font-size: 1rem;
            color: var(--ink-muted);
            transition: color 0.16s ease;
        }

        .sidebar .nav-link:hover {
            background-color: #F4F4F5;
            color: var(--ink-primary);
        }

        .sidebar .nav-link:hover i {
            color: var(--brand);
        }

        .sidebar .nav-link.active {
            background-color: var(--brand-tint);
            color: var(--brand);
            font-weight: 600;
        }

        .sidebar .nav-link.active i {
            color: var(--brand);
        }

        .sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: -0.9rem;
            top: 20%;
            height: 60%;
            width: 3.5px;
            border-radius: 0 4px 4px 0;
            background: linear-gradient(180deg, var(--brand) 0%, var(--accent) 100%);
        }

        /* Glass Topbar */
        .topbar {
            min-height: 62px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-hairline);
            padding: 0.5rem 1.25rem;
        }

        @media (min-width: 992px) {
            .topbar {
                padding: 0 1.75rem;
            }
        }

        .term-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.32rem 0.85rem;
            border-radius: 999px;
            background: var(--accent-tint);
            border: 1px solid var(--accent-border);
            color: #78350F;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .term-badge .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--brand);
            box-shadow: 0 0 0 3px var(--brand-tint-strong);
        }

        /* Minimalist Surfaces & Controls */
        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-hairline) !important;
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02) !important;
        }

        .card-header {
            background: transparent !important;
            border-bottom: 1px solid var(--border-hairline) !important;
            padding: 0.95rem 1.25rem;
        }

        .btn-primary {
            background-color: var(--brand) !important;
            border-color: var(--brand) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 0.5rem 1.05rem;
            border-radius: 9px;
            box-shadow: 0 1px 2px rgba(128, 0, 0, 0.25);
            transition: all 0.15s ease;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--brand-hover) !important;
            border-color: var(--brand-hover) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(128, 0, 0, 0.28);
        }

        .btn-outline-primary {
            color: var(--brand) !important;
            border-color: var(--brand-border) !important;
            background: transparent;
            font-weight: 600;
            font-size: 0.8rem;
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background: var(--brand) !important;
            color: #FFFFFF !important;
        }

        .text-brand { color: var(--brand) !important; }
        .text-gold { color: var(--accent-hover) !important; }
        .bg-brand-tint { background-color: var(--brand-tint) !important; color: var(--brand) !important; }
        .bg-gold-tint { background-color: var(--accent-tint) !important; color: #78350F !important; }

        /* Modern Responsive Tables */
        .table thead th {
            font-size: 0.71rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ink-secondary);
            background-color: #FAFAFA;
            border-bottom: 1px solid var(--border-hairline);
            padding: 0.75rem 1rem;
            white-space: nowrap;
        }

        .table tbody td {
            font-size: 0.86rem;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #F4F4F5;
            color: var(--ink-primary);
        }

        .table-hover tbody tr:hover {
            background-color: #FAFAFA;
        }

        /* Crisp Inputs */
        .form-control, .form-select {
            border-radius: 9px;
            border: 1px solid var(--border-hairline);
            font-size: 0.86rem;
            padding: 0.52rem 0.8rem;
            color: var(--ink-primary);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px var(--brand-tint);
        }

        .password-toggle-btn:hover {
            color: var(--brand) !important;
        }

        /* Profile Footer */
        .profile-box {
            padding: 0.65rem;
            border-radius: 11px;
            background: #FAFAFA;
            border: 1px solid var(--border-hairline);
        }

        .profile-avatar {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--brand);
            border-bottom: 2px solid var(--accent);
            color: #FEF3C7;
            font-size: 0.78rem;
            font-weight: 700;
            display: grid;
            place-items: center;
        }

        /* Mobile Filter Form Improvements */
        @media (max-width: 575.98px) {
            .card-header form {
                width: 100%;
            }
            .card-header form .form-control,
            .card-header form .form-select,
            .card-header form .btn {
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <?php
        $role       = session()->get('role');
        $fullName   = session()->get('full_name') ?? 'User';
        $initials   = strtoupper(substr($fullName, 0, 2));
        $avatarFile = session()->get('profile_image');
        $avatarUrl  = (! empty($avatarFile) && is_file(FCPATH . $avatarFile)) ? base_url($avatarFile) : null;
        $currentUri = uri_string();
        $activeTerm = model(\App\Models\AcademicYearModel::class)->getActiveTerm();
    ?>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <aside class="sidebar d-flex flex-column" id="appSidebar">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="<?= site_url('dashboard') ?>" class="brand-wrap">
                    <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="brand-title">Aimee<span class="text-brand">System</span></span>
                </a>
                <button type="button" class="btn btn-sm btn-light border d-lg-none" id="closeSidebarBtn" aria-label="Close Menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
<ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="<?= site_url('dashboard') ?>" class="nav-link <?= $currentUri === 'dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-grid-1x2"></i> Overview
                    </a>
                </li>

                <?php if (in_array($role, ['admin', 'registrar', 'accounting', 'teacher'])): ?>
                    <li class="nav-item">
                        <a href="<?= site_url('document-requests') ?>" class="nav-link <?= str_starts_with($currentUri, 'document-requests') ? 'active' : '' ?>">
                            <i class="bi bi-shield-check"></i> Document Clearance
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array($role, ['admin', 'registrar'])): ?>
                    <li class="nav-group-label">Admissions & Records</li>
                    <li class="nav-item">
                        <a href="<?= site_url('students') ?>" class="nav-link <?= str_starts_with($currentUri, 'students') ? 'active' : '' ?>">
                            <i class="bi bi-people"></i> Student Records
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('enrollments') ?>" class="nav-link <?= str_starts_with($currentUri, 'enrollments') ? 'active' : '' ?>">
                            <i class="bi bi-journal-check"></i> Enrollment
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('subject-tagging') ?>" class="nav-link <?= str_starts_with($currentUri, 'subject-tagging') ? 'active' : '' ?>">
                            <i class="bi bi-tags"></i> Subject Tagging
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array($role, ['admin', 'registrar', 'teacher'])): ?>
                    <li class="nav-group-label">Academics</li>
                    <li class="nav-item">
                        <a href="<?= site_url('teacher-loads') ?>" class="nav-link <?= str_starts_with($currentUri, 'teacher-loads') ? 'active' : '' ?>">
                            <i class="bi bi-person-workspace"></i> Teacher Loads
                        </a>
                    </li>
                    <li class="nav-item">
                     <a href="<?= site_url('grades') ?>" class="nav-link <?= str_starts_with($currentUri, 'grades') ? 'active' : '' ?>">
                         <i class="bi bi-award"></i> Grade Encoding
                     </a>
                 </li>
                <?php endif; ?>

                <?php if (in_array($role, ['admin', 'accounting'])): ?>
                    <li class="nav-group-label">Finance</li>
                    <li class="nav-item">
                        <a href="<?= site_url('accounting') ?>" class="nav-link <?= str_starts_with($currentUri, 'accounting') ? 'active' : '' ?>">
                            <i class="bi bi-cash-coin"></i> Student Balances
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'student'): ?>
                    <li class="nav-group-label">Student Portal</li>
                    <li class="nav-item">
                        <a href="<?= site_url('my-enrollment') ?>" class="nav-link <?= str_starts_with($currentUri, 'my-enrollment') ? 'active' : '' ?>">
                            <i class="bi bi-card-checklist"></i> My Subjects & Grades
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('my-documents') ?>" class="nav-link <?= str_starts_with($currentUri, 'my-documents') ? 'active' : '' ?>">
                            <i class="bi bi-file-earmark-arrow-up"></i> Request Documents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('my-balance') ?>" class="nav-link <?= str_starts_with($currentUri, 'my-balance') ? 'active' : '' ?>">
                            <i class="bi bi-wallet2"></i> My Balance
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    <li class="nav-group-label">System</li>
                    <li class="nav-item">
                        <a href="<?= site_url('academic-setup') ?>" class="nav-link <?= str_starts_with($currentUri, 'academic-setup') ? 'active' : '' ?>">
                            <i class="bi bi-sliders"></i> Academic Setup
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('users') ?>" class="nav-link <?= str_starts_with($currentUri, 'users') ? 'active' : '' ?>">
                            <i class="bi bi-shield-lock"></i> User Accounts
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="profile-box mt-3">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <a href="<?= site_url('profile') ?>" class="d-flex align-items-center gap-2 overflow-hidden text-decoration-none text-dark flex-grow-1" title="My Profile & Password">
                        <?php if ($avatarUrl): ?>
                            <img src="<?= esc($avatarUrl) ?>" alt="Avatar" class="profile-avatar object-fit-cover flex-shrink-0">
                        <?php else: ?>
                            <div class="profile-avatar flex-shrink-0"><?= esc($initials) ?></div>
                        <?php endif; ?>
                        <div class="overflow-hidden">
                            <div class="fw-semibold text-truncate" style="font-size: 0.8rem;"><?= esc($fullName) ?></div>
                            <div class="text-muted text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                                <?= esc($role) ?> • <span class="text-brand">Profile</span>
                            </div>
                        </div>
                    </a>
                    <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-light border text-secondary px-2 flex-shrink-0" title="Sign out">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="topbar d-flex justify-content-between align-items-center gap-2 sticky-top">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" class="btn btn-sm btn-light border d-lg-none flex-shrink-0" id="openSidebarBtn" aria-label="Open Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <span class="text-muted small d-none d-sm-inline">AimeeSystem</span>
                    <span class="text-muted small d-none d-sm-inline">/</span>
                    <span class="fw-semibold small text-truncate"><?= esc($title ?? 'Overview') ?></span>
                </div>

                <div class="term-badge flex-shrink-0">
                    <span class="pulse-dot"></span>
                    <?php if ($activeTerm): ?>
                        <span class="d-none d-sm-inline">SY <?= esc($activeTerm['school_year']) ?> •</span> <?= esc($activeTerm['semester']) ?>
                    <?php else: ?>
                        No Active Term
                    <?php endif; ?>
                </div>
            </header>

            <main class="p-3 p-md-4 flex-grow-1" style="max-width: 1400px; width: 100%; margin: 0 auto;">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show small rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show small rounded-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar  = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const openBtn  = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');

        function toggleMobileMenu(show) {
            sidebar?.classList.toggle('open', show);
            backdrop?.classList.toggle('show', show);
        }

        openBtn?.addEventListener('click', () => toggleMobileMenu(true));
        closeBtn?.addEventListener('click', () => toggleMobileMenu(false));
        backdrop?.addEventListener('click', () => toggleMobileMenu(false));

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon  = btn.querySelector('i');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>