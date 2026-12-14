<?php $__env->startSection('content'); ?>
<div class="card m4-card">
    <div class="card-header bg-white"><strong>Email and System Alerts</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Date</th><th>Type</th><th>Recipient</th><th>Content</th><th>Status</th><th>Email</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($notification->createdAt); ?></td>
                        <td><?php echo e($notification->type); ?></td>
                        <td><?php echo e($notification->supplierName ?? $notification->companyName ?? $notification->userName ?? 'N/A'); ?></td>
                        <td><?php echo e($notification->content); ?></td>
                        <td><span class="badge bg-info"><?php echo e($notification->status); ?></span></td>
                        <td><?php echo e($notification->emailStatus ?? 'N/A'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted">No notification found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo e($notifications->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.module4_layout', [
    'title' => 'Module 4 - Notifications',
    'pageTitle' => 'Module 4 Notifications'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\UNI\Sem 5\SEM\ktmEdois\resources\views/Module_4/notifications.blade.php ENDPATH**/ ?>