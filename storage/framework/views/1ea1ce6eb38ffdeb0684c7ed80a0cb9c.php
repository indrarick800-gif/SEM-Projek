<?php $__env->startSection('content'); ?>
<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-9">
                <label class="form-label">Search Assigned Task</label>
                <input type="text" name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="DO number, PO number, supplier">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Assigned Delivery Orders</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>DO No.</th>
                    <th>PO No.</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Invoices</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $do): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong><?php echo e($do->DONumber); ?></strong></td>
                        <td><?php echo e($do->PONumber); ?></td>
                        <td><?php echo e(optional($do->supplier)->supplierName ?? optional($do->supplier)->companyName ?? 'N/A'); ?></td>
                        <td><span class="badge bg-secondary"><?php echo e($do->status); ?></span></td>
                        <td><?php echo e($do->createdDate); ?></td>
                        <td><?php echo e($do->invoices->count()); ?></td>
                        <td><a href="<?php echo e(route('module4.do.review', $do->DOID)); ?>" class="btn btn-sm btn-primary">Open Review</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted">No assigned task found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo e($tasks->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.module4_layout', [
    'title' => 'Module 4 - Officer Tasks',
    'pageTitle' => 'Officer Review Tasks'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\UNI\Sem 5\SEM\ktmEdois\resources\views/Module_4/officer_tasks.blade.php ENDPATH**/ ?>