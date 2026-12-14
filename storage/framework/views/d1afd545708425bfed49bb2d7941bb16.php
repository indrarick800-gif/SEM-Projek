

<?php $__env->startSection('content'); ?>

<div class="vendor-hero">
    <div>
        <h1>Vendor Homepage</h1>
        <p>Manage Delivery Order submission easily.</p>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Delivery Order Status</h1>
        <p class="m2-subtitle">Track submitted delivery orders and review their approval status.</p>
    </div>

    <a href="<?php echo e(route('module2.do-delivering.do.create')); ?>" class="btn btn-primary">
        <i class="bi bi-upload me-1"></i> Submit DO
    </a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card m2-stat-card m2-bg-gradient-warning shadow">
            <div class="card-body">
                <h6>Submitted / Under Review</h6>
                <h2><?php echo e($submittedCount); ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card m2-stat-card m2-bg-gradient-success shadow">
            <div class="card-body">
                <h6>Approved</h6>
                <h2><?php echo e($approvedCount); ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card m2-stat-card m2-bg-gradient-danger shadow">
            <div class="card-body">
                <h6>Rejected</h6>
                <h2><?php echo e($rejectedCount); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">Delivery Order List</h6>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>DO Number</th>
                    <th>PO Number</th>
                    <th>Supplier</th>
                    <th>Project Reference</th>
                    <th>Status</th>
                    <th>Reason</th>
                    <th width="160">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $allDeliveryOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $do): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($do->DONumber); ?></td>

                        <td><?php echo e($do->PONumber ?? 'N/A'); ?></td>

                        <td>
                            <?php echo e(optional($do->supplier)->supplierName ?? 'N/A'); ?>

                        </td>

                        <td><?php echo e($do->projectReference ?? 'N/A'); ?></td>

                        <td>
                            <?php if($do->status === 'Approved'): ?>
                                <span class="badge bg-success"><?php echo e($do->status); ?></span>
                            <?php elseif($do->status === 'Rejected'): ?>
                                <span class="badge bg-danger"><?php echo e($do->status); ?></span>
                            <?php elseif($do->status === 'Under Review'): ?>
                                <span class="badge bg-info text-dark"><?php echo e($do->status); ?></span>
                            <?php elseif($do->status === 'Draft'): ?>
                                <span class="badge bg-secondary"><?php echo e($do->status); ?></span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?php echo e($do->status); ?></span>
                            <?php endif; ?>
                        </td>

                        <td><?php echo e($do->reason ?? 'N/A'); ?></td>

                        <td>
    <?php if(strtolower((string) $do->status) === 'draft'): ?>
        <a href="<?php echo e(route('module2.do-delivering.do.edit', $do->DOID)); ?>"
           class="btn btn-warning btn-sm">
            Continue Draft
        </a>
    <?php else: ?>
        <a href="<?php echo e(route('module2.do-delivering.show', $do->DOID)); ?>"
           class="btn btn-primary btn-sm">
            View
        </a>
    <?php endif; ?>
</td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No delivery orders found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vendor_delivery_order_layout', [
    'title' => 'Vendor Delivery Orders',
    'pageTitle' => 'Vendor Delivery Orders'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdois\resources\views/Module_2/vendor_do_list.blade.php ENDPATH**/ ?>