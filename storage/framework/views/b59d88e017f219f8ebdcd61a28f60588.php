<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'Module 4 - KTM eDOIS'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --ktm-primary: #159f91;
            --ktm-primary-dark: #0e766d;
            --ktm-primary-soft: #e8f7f5;
            --ktm-body-bg: #f4f7f8;
            --ktm-text: #222222;
            --ktm-muted: #6b7280;
            --ktm-border: #e5e7eb;
        }

        body {
            margin: 0;
            background: var(--ktm-body-bg);
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ktm-text);
        }

        .m4-app {
            min-height: 100vh;
        }

        /* Same green top bar used by Vendor Registry / Module 1 layout */
        .m4-topbar {
            height: 74px;
            background: var(--ktm-primary);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 48px;
        }

        .m4-system-title {
            font-size: 26px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .m4-user-area {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 16px;
            font-weight: 500;
        }

        .m4-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--ktm-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .m4-logout {
            color: #ffffff;
            font-size: 26px;
            text-decoration: none;
        }

        .m4-logout:hover {
            color: #e7fffb;
        }

        .m4-shell {
            display: flex;
            min-height: calc(100vh - 74px);
        }

        /* Sidebar changed from blue to the Vendor Registry white/teal colour scheme */
        .m4-sidebar {
            width: 280px;
            background: #ffffff;
            border-right: 1px solid var(--ktm-border);
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.04);
        }

        .m4-brand {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 24px 22px;
            border-bottom: 1px solid var(--ktm-border);
        }

        .m4-logo-box {
            width: 64px;
            height: 54px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--ktm-primary), var(--ktm-primary-dark));
            color: #ffffff;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 1px;
        }

        .m4-panel-title {
            color: var(--ktm-primary);
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.4px;
            line-height: 1.1;
        }

        .m4-panel-subtitle {
            color: var(--ktm-muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .m4-nav {
            padding: 18px;
        }

        .m4-sidebar a {
            color: #2b2b2b;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .m4-sidebar a i {
            color: var(--ktm-primary);
            font-size: 18px;
        }

        .m4-sidebar a:hover,
        .m4-sidebar a.active {
            background: var(--ktm-primary-soft);
            color: var(--ktm-primary);
        }

        .m4-sidebar .m4-back-link {
            border: 1px solid var(--ktm-border);
            background: #ffffff;
        }

        .m4-sidebar .m4-back-link:hover {
            border-color: var(--ktm-primary);
            background: var(--ktm-primary-soft);
        }

        .m4-content {
            flex: 1;
            padding: 34px 48px;
        }

        .m4-page-title {
            font-size: 30px;
            font-weight: 800;
            color: var(--ktm-primary);
            margin-bottom: 6px;
        }

        .small-muted {
            color: var(--ktm-muted);
            font-size: 14px;
        }

        .m4-card,
        .card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(21, 159, 145, 0.08);
        }

        .card-header {
            border-radius: 16px 16px 0 0 !important;
            border-bottom: 1px solid var(--ktm-border);
        }

        .card-header strong,
        .m4-card h6 {
            color: var(--ktm-primary);
            font-weight: 800;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: var(--ktm-primary);
            color: #ffffff;
        }

        .table thead th {
            padding: 14px;
            font-size: 14px;
            letter-spacing: 0.3px;
            color: #ffffff;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background: #eefaf8;
        }

        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 9px 16px;
        }

        .btn-primary {
            background: var(--ktm-primary);
            border-color: var(--ktm-primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--ktm-primary-dark);
            border-color: var(--ktm-primary-dark);
        }

        .btn-outline-primary {
            color: var(--ktm-primary);
            border-color: var(--ktm-primary);
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background: var(--ktm-primary);
            border-color: var(--ktm-primary);
            color: #ffffff;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--ktm-primary);
            box-shadow: 0 0 0 0.2rem rgba(21, 159, 145, 0.2);
        }

        .badge {
            padding: 8px 11px;
            border-radius: 8px;
            font-size: 12px;
        }

        .badge-soft {
            padding: 8px 12px;
            border-radius: 20px;
        }

        .alert {
            border-radius: 12px;
        }

        .action-form {
            display: inline-block;
        }

        @media (max-width: 992px) {
            .m4-topbar {
                padding: 0 20px;
            }

            .m4-system-title {
                font-size: 20px;
            }

            .m4-welcome {
                display: none;
            }

            .m4-shell {
                display: block;
            }

            .m4-sidebar {
                width: 100%;
                min-height: auto;
                border-right: 0;
                border-bottom: 1px solid var(--ktm-border);
            }

            .m4-brand {
                padding: 18px;
            }

            .m4-content {
                padding: 24px 18px;
            }
        }
    </style>
</head>
<body>
<?php
    $m4User = auth('web')->user();
    $m4Role = strtolower((string) ($m4User->role ?? ''));
    $isAdmin = $m4Role === 'admin';
    $isOfficer = $m4Role === 'officer';
    $isFinance = $m4Role === 'finance';
?>

<div class="m4-app">
    <div class="m4-topbar">
        <div class="m4-system-title">KTM eDOIS System</div>

        <div class="m4-user-area">
            <div class="m4-avatar">
                <i class="bi bi-person-circle"></i>
            </div>

            <div class="m4-welcome">
                <?php if(auth()->guard('web')->check()): ?>
                    Welcome, <?php echo e($m4User->name); ?>

                    <?php if($m4User->role): ?>
                        (<?php echo e($m4User->role); ?>)
                    <?php endif; ?>
                <?php else: ?>
                    Welcome, Guest
                <?php endif; ?>
            </div>

            <?php if(auth()->guard('web')->check()): ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="m4-logout border-0 bg-transparent" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="m4-shell">
        <aside class="m4-sidebar">
            <div class="m4-brand">
                <div class="m4-logo-box">KTMB</div>
                <div>
                    <div class="m4-panel-title">MODULE 4</div>
                    <div class="m4-panel-subtitle">Internal Review & Approval</div>
                </div>
            </div>

            <nav class="m4-nav">
                <a href="<?php echo e(route('officer.vendor-registry')); ?>" class="m4-back-link">
                    <i class="bi bi-arrow-left-circle me-2"></i>Back to Vendor Registry
                </a>

                <hr>

                <a href="<?php echo e(route('module4.home')); ?>" class="<?php echo e(request()->routeIs('module4.home') ? 'active' : ''); ?>">
                    <i class="bi bi-house me-2"></i>Module Home
                </a>

                <?php if($isAdmin): ?>
                    <a href="<?php echo e(route('module4.admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('module4.admin.dashboard') ? 'active' : ''); ?>">
                        <i class="bi bi-kanban me-2"></i>Assign Reviewer
                    </a>
                <?php endif; ?>

                <?php if($isAdmin || $isOfficer): ?>
                    <a href="<?php echo e(route('module4.officer.tasks')); ?>" class="<?php echo e(request()->routeIs('module4.officer.*') || request()->routeIs('module4.do.*') ? 'active' : ''); ?>">
                        <i class="bi bi-clipboard-check me-2"></i>Officer Tasks
                    </a>
                <?php endif; ?>

                <?php if($isAdmin || $isFinance): ?>
                    <a href="<?php echo e(route('module4.finance.invoices')); ?>" class="<?php echo e(request()->routeIs('module4.finance.*') ? 'active' : ''); ?>">
                        <i class="bi bi-receipt me-2"></i>Finance Invoices
                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('module4.notifications')); ?>" class="<?php echo e(request()->routeIs('module4.notifications') ? 'active' : ''); ?>">
                    <i class="bi bi-bell me-2"></i>Notifications
                </a>

                <a href="<?php echo e(route('module4.audit-log')); ?>" class="<?php echo e(request()->routeIs('module4.audit-log') ? 'active' : ''); ?>">
                    <i class="bi bi-clock-history me-2"></i>Audit Log
                </a>
            </nav>
        </aside>

        <main class="m4-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="m4-page-title mb-1"><?php echo e($pageTitle ?? 'Internal Review & Approval'); ?></h1>
                    <div class="small-muted">Assign reviewer, review DO/invoice, forward to Finance, notify users, and record audit logs.</div>
                </div>

                <div class="text-end small-muted d-none d-md-block">
                    <?php if(auth()->guard('web')->check()): ?>
                        <strong><?php echo e($m4User->name); ?></strong><br>
                        Role: <?php echo e($m4User->role); ?>

                    <?php endif; ?>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ktmEdoisIntegrated_M1_M2_M3\resources\views/layouts/module4_layout.blade.php ENDPATH**/ ?>