<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Finance Review</h6><h3><?php echo e($stats['financeReview']); ?></h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Payment Processing</h6><h3><?php echo e($stats['paymentProcessing']); ?></h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Paid</h6><h3><?php echo e($stats['paid']); ?></h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Rejected</h6><h3><?php echo e($stats['rejected']); ?></h3></div></div></div>
</div>

<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5"><label class="form-label">Search</label><input type="text" name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="Invoice, DO, supplier"></div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <?php $__currentLoopData = ['Finance Review','Payment Processing','Paid','Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Filter</button></div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Invoices Forwarded to Finance</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Invoice No.</th><th>DO No.</th><th>Supplier</th><th>Status</th><th>Total</th><th>Issue Date</th><th>Action</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong><?php echo e($invoice->getFormattedInvoiceNumber()); ?></strong></td>
                        <td><?php echo e(optional($invoice->deliveryOrder)->DONumber ?? 'N/A'); ?></td>
                        <td><?php echo e(optional($invoice->supplier)->supplierName ?? optional($invoice->supplier)->companyName ?? 'N/A'); ?></td>
                        <td><span class="badge bg-secondary"><?php echo e($invoice->status); ?></span></td>
                        <td>RM <?php echo e(number_format($invoice->total, 2)); ?></td>
                        <td><?php echo e(optional($invoice->issueDate)->format('d/m/Y') ?? $invoice->issueDate); ?></td>
                        <td><a href="<?php echo e(route('module4.finance.invoice.show', $invoice->invoiceID)); ?>" class="btn btn-sm btn-primary">Review</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted">No finance invoices found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo e($invoices->withQueryString()->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.module4_layout', [
    'title' => 'Module 4 - Finance Invoices',
    'pageTitle' => 'Finance Invoice Review'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdoisIntegrated_M1_M2_M3\resources\views/Module_4/finance_invoice_list.blade.php ENDPATH**/ ?>