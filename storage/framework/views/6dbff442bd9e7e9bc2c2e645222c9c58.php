<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Invoice Management</h1>
        <p class="m2-subtitle">Manage invoices, track claim status, and view payment history.</p>
    </div>

    <div>
        <a href="<?php echo e(route('module3.invoice.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Create Invoice
        </a>
        <a href="<?php echo e(route('module3.invoice.export')); ?>" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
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

<?php if($errors->has('access')): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <?php echo e($errors->first('access')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-primary shadow">
            <div class="card-body">
                <h6>Total</h6>
                <h2><?php echo e($stats['total']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-secondary shadow" style="background: linear-gradient(45deg, #6c757d, #4a4f55);">
            <div class="card-body">
                <h6>Draft</h6>
                <h2><?php echo e($stats['draft']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-info shadow">
            <div class="card-body">
                <h6>Submitted</h6>
                <h2><?php echo e($stats['submitted']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-warning shadow">
            <div class="card-body">
                <h6>Under Review</h6>
                <h2><?php echo e($stats['underReview']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-success shadow">
            <div class="card-body">
                <h6>Approved</h6>
                <h2><?php echo e($stats['approved']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-danger shadow">
            <div class="card-body">
                <h6>Rejected</h6>
                <h2><?php echo e($stats['rejected']); ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card shadow border-0 mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('module3.invoice.index')); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="search" class="form-label fw-bold">Search</label>
                <input type="text"
                       id="search"
                       name="search"
                       class="form-control"
                       value="<?php echo e(request('search')); ?>"
                       placeholder="Search by invoice #, supplier...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label fw-bold">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="Draft" <?php echo e(request('status') == 'Draft' ? 'selected' : ''); ?>>Draft</option>
                    <option value="Submitted" <?php echo e(request('status') == 'Submitted' ? 'selected' : ''); ?>>Submitted</option>
                    <option value="Finance Review" <?php echo e(request('status') == 'Finance Review' ? 'selected' : ''); ?>>Finance Review</option>
                    <option value="Approved" <?php echo e(request('status') == 'Approved' ? 'selected' : ''); ?>>Approved</option>
                    <option value="Paid" <?php echo e(request('status') == 'Paid' ? 'selected' : ''); ?>>Paid</option>
                    <option value="Rejected" <?php echo e(request('status') == 'Rejected' ? 'selected' : ''); ?>>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label fw-bold">Date From</label>
                <input type="date" id="date_from" name="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label fw-bold">Date To</label>
                <input type="date" id="date_to" name="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-50">Filter</button>
                <a href="<?php echo e(route('module3.invoice.index')); ?>" class="btn btn-secondary w-50">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Invoice Table -->
<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">Invoice List</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Supplier</th>
                        <th>DO #</th>
                        <th>Issue Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="fw-bold"><?php echo e($invoice->getFormattedInvoiceNumber()); ?></td>
                            <td><?php echo e(optional($invoice->supplier)->supplierName ?? 'N/A'); ?></td>
                            <td><?php echo e(optional($invoice->deliveryOrder)->DONumber ?? 'N/A'); ?></td>
                            <td><?php echo e($invoice->issueDate ? $invoice->issueDate->format('d/m/Y') : 'N/A'); ?></td>
                            <td><strong>RM <?php echo e(number_format($invoice->total, 2)); ?></strong></td>
                            <td>
                                <span class="badge <?php echo e($invoice->getStatusBadgeClass()); ?>">
                                    <?php echo e($invoice->getStatusLabel()); ?>

                                </span>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo e(route('module3.invoice.show', $invoice->invoiceID)); ?>"
                                   class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if($invoice->isEditable()): ?>
                                <a href="<?php echo e(route('module3.invoice.edit', $invoice->invoiceID)); ?>"
                                   class="btn btn-sm btn-warning" title="Continue Draft">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <?php endif; ?>
                                <a href="<?php echo e(route('module3.invoice.preview', $invoice->invoiceID)); ?>"
                                   class="btn btn-sm btn-success" title="Preview PDF" target="_blank">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No invoices found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        <?php echo e($invoices->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vendor_delivery_order_layout', [
    'title' => 'Invoice Management',
    'pageTitle' => 'Invoice Management'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdois\resources\views/Module_3/invoice_list.blade.php ENDPATH**/ ?>