<?php $__env->startSection('content'); ?>
<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-7">
                <label class="form-label">Filter by Action</label>
                <input type="text" name="action" class="form-control" value="<?php echo e(request('action')); ?>" placeholder="APPROVE, REJECT, ASSIGN">
            </div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Filter</button></div>
            <div class="col-md-3 d-flex align-items-end"><a href="<?php echo e(route('module4.audit-log.download')); ?>" class="btn btn-success w-100">Download CSV</a></div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Audit Records</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Timestamp</th><th>Username</th><th>Module</th><th>Action</th><th>Description</th><th>Affected Record</th><th>Status</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($log->timeStamp); ?></td>
                        <td><?php echo e($log->username ?? $log->customerUsername ?? $log->userName ?? '-'); ?></td>
                        <td><?php echo e($log->module ?? 'Module 4'); ?></td>
                        <td><?php echo e($log->action); ?></td>
                        <td><?php echo e($log->description ?? $log->action); ?></td>
                        <td><?php echo e($log->affectedRecord); ?></td>
                        <td><span class="badge bg-success"><?php echo e($log->status ?? 'Success'); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted">No audit log found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo e($logs->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.module4_layout', [
    'title' => 'Module 4 - Audit Log',
    'pageTitle' => 'System Audit Log'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\UNI\Sem 5\SEM\ktmEdois\resources\views/Module_4/audit_log.blade.php ENDPATH**/ ?>