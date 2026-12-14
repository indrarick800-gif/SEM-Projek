<?php $__env->startSection('content'); ?>

<h1 class="m2-page-title">Vendor Profile</h1>
<p class="m2-subtitle">View your registered vendor information (read-only).</p>

<?php if($notFound ?? false): ?>
    <div class="alert alert-danger" role="alert">Vendor record not found.</div>
<?php else: ?>
    <?php if($isInactive ?? false): ?>
        <div class="alert alert-warning" role="alert">Access restricted. Vendor is inactive.</div>
    <?php elseif($isVerified ?? false): ?>
        <div class="alert alert-success" role="alert">Vendor status: Verified.</div>
    <?php elseif($isActive ?? false): ?>
        <div class="alert alert-success" role="alert">Vendor status: Active.</div>
    <?php endif; ?>

    <div class="card shadow border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">Vendor Profile Details</h6>
            <span class="badge bg-secondary">Read Only</span>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Supplier ID</label>
                    <input type="text" class="form-control" value="<?php echo e($supplier->supplierID); ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Company Registration No.</label>
                    <input type="text" class="form-control" value="<?php echo e($supplier->supplierCompRegNo ?? '—'); ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Company Name</label>
                    <input type="text" class="form-control" value="<?php echo e($supplier->supplierCompName ?? '—'); ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Number</label>
                    <input type="text" class="form-control" value="<?php echo e($supplier->supplierCtcNo ?? '—'); ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Person</label>
                    <input type="text" class="form-control" value="<?php echo e($supplier->supplierCtcPerson ?? '—'); ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="text" class="form-control" value="<?php echo e($supplier->supplierEmailAdd ?? '—'); ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Expired Date</label>
                    <input type="text" class="form-control"
                           value="<?php echo e($supplier->supplierExpiredDate ? \Illuminate\Support\Carbon::parse($supplier->supplierExpiredDate)->format('d M Y, h:i A') : '—'); ?>"
                           readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Status</label>
                    <input type="text" class="form-control" value="<?php echo e($supplier->supplierCtcStatus ?? '—'); ?>" readonly>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vendor_delivery_order_layout', ['title' => 'Vendor Profile'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdois\resources\views/Module_1/VendorProfile.blade.php ENDPATH**/ ?>