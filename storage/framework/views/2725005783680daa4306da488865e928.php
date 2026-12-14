<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KTM eDOIS - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/vendor_delivery_order.css', 'resources/css/login.css']); ?>
</head>
<body>

<div class="login-page">

    <header class="login-topbar">
        <div class="login-system-title">KTM eDOIS System</div>
    </header>

    <main class="login-main">
        <div class="login-card">

            <div class="login-card-header">
                <div class="login-logo-box">KTMB</div>
                <h1>Sign In</h1>
                <p>Enter your credentials to access the eDOIS system</p>
            </div>

            <div class="login-card-body">

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger login-alert" role="alert">
                        <?php echo e($errors->first('login') ?: $errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('login.submit')); ?>" method="POST" id="loginForm">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label for="username" class="login-form-label">Username</label>
                        <input type="text"
                               id="username"
                               name="username"
                               class="form-control"
                               value="<?php echo e(old('username')); ?>"
                               placeholder="Enter your username"
                               autocomplete="username">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="login-form-label">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter your password"
                               autocomplete="current-password">
                    </div>

                    <div class="mb-4">
                        <label class="login-form-label d-block mb-2">Role</label>
                        <div class="login-role-options">
                            <div class="login-role-option">
                                <input type="radio"
                                       id="role_vendor"
                                       name="role"
                                       value="Vendor"
                                       <?php echo e(old('role', 'Vendor') === 'Vendor' ? 'checked' : ''); ?>>
                                <label for="role_vendor" class="login-role-label">
                                    <i class="bi bi-building"></i>
                                    Vendor
                                </label>
                            </div>
                            <div class="login-role-option">
                                <input type="radio"
                                       id="role_officer"
                                       name="role"
                                       value="KTMB Officer"
                                       <?php echo e(old('role') === 'KTMB Officer' ? 'checked' : ''); ?>>
                                <label for="role_officer" class="login-role-label">
                                    <i class="bi bi-person-badge"></i>
                                    KTMB Officer
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary login-btn">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </form>

                <div class="login-footer">
                    Keretapi Tanah Melayu Berhad &mdash; Electronic Delivery Order Information System
                </div>
            </div>
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\ktmEdoisIntegrated_M1_M2_M3\resources\views/Module_1/login.blade.php ENDPATH**/ ?>