

<?php $__env->startSection('content'); ?>

<h1 class="m2-page-title">Notifications</h1>
<p class="m2-subtitle">View notifications related to your vendor account.</p>

<?php if($errors->has('notification')): ?>
    <div class="alert alert-danger" role="alert"><?php echo e($errors->first('notification')); ?></div>
<?php endif; ?>

<?php if($selectedNotification ?? false): ?>
    <div class="mb-3">
        <a href="<?php echo e(route('vendor.notifications')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Notification List
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">Notification Details</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted">Notification ID</label>
                    <p class="mb-0"><?php echo e($selectedNotification->notificationID); ?></p>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted">Type</label>
                    <p class="mb-0"><?php echo e($selectedNotification->type ?? '—'); ?></p>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted">Status</label>
                    <p class="mb-0">
                        <span class="badge <?php echo e(strcasecmp($selectedNotification->status ?? '', 'Unread') === 0 ? 'bg-warning text-dark' : 'bg-success'); ?>">
                            <?php echo e($selectedNotification->status ?? '—'); ?>

                        </span>
                    </p>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold text-muted">Created At</label>
                <p class="mb-0">
                    <?php echo e($selectedNotification->createdAt
                        ? $selectedNotification->createdAt->format('d M Y, h:i A')
                        : '—'); ?>

                </p>
            </div>
            <div>
                <label class="form-label fw-bold text-muted">Full Content</label>
                <div class="p-3 bg-light rounded border"><?php echo e($selectedNotification->content ?? '—'); ?></div>
            </div>
        </div>
    </div>
<?php else: ?>
    <?php if($noNotifications ?? false): ?>
        <div class="alert alert-info" role="alert">No notification available.</div>
    <?php else: ?>
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Notification List</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Notification ID</th>
                                <th>Type</th>
                                <th>Content Summary</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($notification->notificationID); ?></td>
                                    <td><?php echo e($notification->type ?? '—'); ?></td>
                                    <td><?php echo e($notification->contentSummary); ?></td>
                                    <td>
                                        <span class="badge <?php echo e(strcasecmp($notification->status ?? '', 'Unread') === 0 ? 'bg-warning text-dark' : 'bg-success'); ?>">
                                            <?php echo e($notification->status ?? '—'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <?php echo e($notification->createdAt
                                            ? $notification->createdAt->format('d M Y, h:i A')
                                            : '—'); ?>

                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo e(route('vendor.notifications.show', $notification->notificationID)); ?>"
                                           class="btn btn-sm btn-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vendor_delivery_order_layout', ['title' => 'Notifications'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdois\resources\views/Module_1/Notification.blade.php ENDPATH**/ ?>