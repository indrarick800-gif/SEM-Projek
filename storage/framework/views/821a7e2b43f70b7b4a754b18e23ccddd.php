<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($title ?? 'KTM eDOIS'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/vendor_delivery_order.css']); ?>
    <?php if(request()->routeIs('module3.invoice.*')): ?>
        <link rel="stylesheet" href="<?php echo e(asset('invoice.css')); ?>">
    <?php endif; ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
<?php
    $isVendor = auth('vendor')->check();
    $isOfficer = auth('web')->check();
    $vendorUser = $isVendor ? auth('vendor')->user() : null;
    $vendorCanSubmit = $vendorUser
        ? \App\Services\APIMiddleware::allowsAccess($vendorUser->supplierCtcStatus ?? '')
        : false;
?>

<div class="vendor-app">
    <div class="vendor-topbar">
        <div class="vendor-system-title">KTM eDOIS System</div>

        <div class="vendor-user-area">
            <?php if($isVendor): ?>
                <a href="<?php echo e(route('vendor.profile')); ?>" class="vendor-avatar" title="View Vendor Profile">
                    <i class="bi bi-person-circle"></i>
                </a>
            <?php else: ?>
                <div class="vendor-avatar">
                    <i class="bi bi-person-circle"></i>
                </div>
            <?php endif; ?>

            <div class="vendor-welcome">
                <?php if($isVendor): ?>
                    Welcome, <?php echo e(optional($vendorUser)->supplierCompName ?? 'Vendor'); ?> (Vendor)
                <?php elseif($isOfficer): ?>
                    Welcome, <?php echo e(auth('web')->user()->name); ?>

                    <?php if(auth('web')->user()->role): ?>
                        (<?php echo e(auth('web')->user()->role); ?>)
                    <?php endif; ?>
                <?php else: ?>
                    Welcome, Guest
                <?php endif; ?>
            </div>

            <?php if($isVendor || $isOfficer): ?>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="vendor-logout border-0 bg-transparent" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg vendor-navbar">
        <div class="container-fluid px-5">
            <?php if($isOfficer): ?>
                <a class="navbar-brand vendor-brand" href="<?php echo e(route('officer.vendor-registry')); ?>">
                    <div class="vendor-logo-box">KTMB</div>
                    <div>
                        <div class="vendor-panel-title">KTMB OFFICER</div>
                        <small class="vendor-panel-subtitle">Vendor Registry and API Monitoring</small>
                    </div>
                </a>
            <?php else: ?>
                <a class="navbar-brand vendor-brand" href="<?php echo e(route('module2.do-delivering.index')); ?>">
                    <div class="vendor-logo-box">KTMB</div>
                    <div>
                        <div class="vendor-panel-title">VENDOR</div>
                        <small class="vendor-panel-subtitle">Delivery Order & Invoice Submission Panel</small>
                    </div>
                </a>
            <?php endif; ?>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNav">
                <ul class="navbar-nav align-items-lg-center">
                    <?php if($isVendor): ?>
                        <li class="nav-item">
                            <?php if($vendorCanSubmit): ?>
                                <a class="nav-link <?php echo e(request()->routeIs('module2.do-delivering.index') ? 'active' : ''); ?>"
                                   href="<?php echo e(route('module2.do-delivering.index')); ?>">
                                    Home
                                </a>
                            <?php else: ?>
                                <span class="nav-link text-muted" title="Access restricted. Vendor is inactive.">Home</span>
                            <?php endif; ?>
                        </li>

                        <li class="nav-item dropdown">
                            <?php if($vendorCanSubmit): ?>
                                <a class="nav-link dropdown-toggle <?php echo e(request()->routeIs('module2.do-delivering.*') ? 'active' : ''); ?>"
                                   href="#" role="button" data-bs-toggle="dropdown">
                                    Delivery Order
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('module2.do-delivering.index')); ?>">
                                            DO Status
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('module2.do-delivering.do.create')); ?>">
                                            Submit DO
                                        </a>
                                    </li>
                                </ul>
                            <?php else: ?>
                                <span class="nav-link text-muted" title="Access restricted. Vendor is inactive.">
                                    Delivery Order
                                </span>
                            <?php endif; ?>
                        </li>


                        <li class="nav-item dropdown">
                            <?php if($vendorCanSubmit): ?>
                                <a class="nav-link dropdown-toggle <?php echo e(request()->routeIs('module3.invoice.*') ? 'active' : ''); ?>"
                                   href="#" role="button" data-bs-toggle="dropdown">
                                    Invoice
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('module3.invoice.index')); ?>">
                                            Invoice Status
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo e(route('module3.invoice.create')); ?>">
                                            Create Invoice
                                        </a>
                                    </li>
                                </ul>
                            <?php else: ?>
                                <span class="nav-link text-muted" title="Access restricted. Vendor is inactive.">
                                    Invoice
                                </span>
                            <?php endif; ?>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('vendor.profile') ? 'active' : ''); ?>"
                               href="<?php echo e(route('vendor.profile')); ?>">
                                Profile
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('vendor.notifications*') ? 'active' : ''); ?>"
                               href="<?php echo e(route('vendor.notifications')); ?>">
                                Notifications
                            </a>
                        </li>
                    <?php elseif($isOfficer): ?>
                        <?php
                            $internalRole = strtolower((string) (auth('web')->user()->role ?? ''));

                            $module4Route = match ($internalRole) {
                                'admin' => 'module4.admin.dashboard',
                                'finance' => 'module4.finance.invoices',
                                default => 'module4.officer.tasks',
                            };

                            $module4Label = match ($internalRole) {
                                'admin' => 'Review & Approval',
                                'finance' => 'Finance Review',
                                default => 'My Review Tasks',
                            };
                        ?>

                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('officer.vendor-registry*') ? 'active' : ''); ?>"
                               href="<?php echo e(route('officer.vendor-registry')); ?>">
                                Vendor Registry
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('module4.*') ? 'active' : ''); ?>"
                               href="<?php echo e(route($module4Route)); ?>">
                                <i class="bi bi-clipboard-check me-1"></i><?php echo e($module4Label); ?>

                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="vendor-main">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->has('access')): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <?php echo e($errors->first('access')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->any() && ! $errors->has('access')): ?>
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\UNI\Sem 5\SEM\ktmEdois\resources\views/layouts/vendor_delivery_order_layout.blade.php ENDPATH**/ ?>