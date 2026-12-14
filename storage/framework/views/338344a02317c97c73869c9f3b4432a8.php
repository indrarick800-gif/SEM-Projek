<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Submitted</h6><h3><?php echo e($stats['submitted']); ?></h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Under Review</h6><h3><?php echo e($stats['underReview']); ?></h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Approved</h6><h3><?php echo e($stats['approved']); ?></h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Rejected</h6><h3><?php echo e($stats['rejected']); ?></h3></div></div></div>
</div>

<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="DO number, PO number, supplier">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <?php $__currentLoopData = ['Submitted','Under Review','Approved','Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Delivery Orders</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>DO No.</th>
                    <th>PO No.</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Assigned Reviewer</th>
                    <th>Assign Reviewer</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $deliveryOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $do): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong><?php echo e($do->DONumber); ?></strong></td>
                        <td><?php echo e($do->PONumber); ?></td>
                        <td><?php echo e(optional($do->supplier)->supplierName ?? optional($do->supplier)->companyName ?? 'N/A'); ?></td>
                        <td><span class="badge bg-secondary"><?php echo e($do->status); ?></span></td>
                        <td>
                            <?php if(empty($do->userID)): ?>
                                <span class="text-muted">Not Assigned</span>
                            <?php else: ?>
                                <span class="badge bg-success">
                                    Assigned to <?php echo e(optional($do->customer)->name ?? optional($do->customer)->username ?? 'Reviewer'); ?>

                                </span>
                            <?php endif; ?>
                        </td>
                        <td style="min-width:260px;">
                            <?php if(empty($do->userID)): ?>
                                <form method="POST" action="<?php echo e(route('module4.admin.assign', $do->DOID)); ?>" class="d-flex gap-2">
                                    <?php echo csrf_field(); ?>
                                    <select name="userID" class="form-select form-select-sm" required>
                                        <option value="">Select officer</option>
                                        <?php $__currentLoopData = $officers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $officer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($officer->userID); ?>">
                                                <?php echo e($officer->name ?? $officer->username); ?> (<?php echo e($officer->role); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <button class="btn btn-sm btn-primary" type="submit">Assign</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary" type="button" disabled>
                                    Already Assigned
                                </button>
                            <?php endif; ?>
                        </td>
                        <td><a href="<?php echo e(route('module4.do.review', $do->DOID)); ?>" class="btn btn-sm btn-outline-primary">Review</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted">No Delivery Orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo e($deliveryOrders->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.module4_layout', [
    'title' => 'Review & Approval - Assign Reviewer',
    'pageTitle' => 'Assign Reviewer Dashboard'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\UNI\Sem 5\SEM\ktmEdois\resources\views/Module_4/admin_dashboard.blade.php ENDPATH**/ ?>