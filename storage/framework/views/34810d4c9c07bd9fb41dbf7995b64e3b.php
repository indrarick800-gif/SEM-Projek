<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-7">
        <div class="card m4-card mb-4">
            <div class="card-header bg-white"><strong>Invoice Details</strong></div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="35%">Invoice Number</th><td><?php echo e($invoice->getFormattedInvoiceNumber()); ?></td></tr>
                    <tr><th>Status</th><td><span class="badge bg-secondary"><?php echo e($invoice->status); ?></span></td></tr>
                    <tr><th>Supplier</th><td><?php echo e(optional($invoice->supplier)->supplierName ?? optional($invoice->supplier)->companyName ?? 'N/A'); ?></td></tr>
                    <tr><th>Delivery Order</th><td><?php echo e(optional($invoice->deliveryOrder)->DONumber ?? 'N/A'); ?></td></tr>
                    <tr><th>PO Number</th><td><?php echo e(optional($invoice->deliveryOrder)->PONumber ?? 'N/A'); ?></td></tr>
                    <tr><th>Issue Date</th><td><?php echo e(optional($invoice->issueDate)->format('d/m/Y') ?? $invoice->issueDate); ?></td></tr>
                    <tr><th>Description</th><td><?php echo e($invoice->description ?? '-'); ?></td></tr>
                    <tr><th>Reason</th><td><?php echo e($invoice->reason ?? '-'); ?></td></tr>
                </table>
                <?php
                    $deliveryOrderProof = optional($invoice->deliveryOrder)->proofLink;
                    $invoiceProofFallback = $invoice->proofofDelivery;
                    $hasProofOfDelivery = !empty($deliveryOrderProof) || !empty($invoiceProofFallback);
                ?>

                <?php if($hasProofOfDelivery): ?>
                    <a class="btn btn-outline-success" href="<?php echo e(route('module4.finance.invoice.proof', $invoice->invoiceID)); ?>" target="_blank">
                        View Delivery Order Proof
                    </a>
                    <div class="small text-muted mt-2">
                        Proof of Delivery is retrieved from the related Delivery Order record.
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        No Proof of Delivery is available for the related Delivery Order.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card m4-card">
            <div class="card-header bg-white"><strong>Calculation Details</strong></div>
            <div class="card-body">
                <table class="table">
                    <tr><th>Subtotal</th><td class="text-end">RM <?php echo e(number_format($invoice->subTotal, 2)); ?></td></tr>
                    <tr><th>Tax</th><td class="text-end">RM <?php echo e(number_format($invoice->tax, 2)); ?></td></tr>
                    <tr><th>Discount</th><td class="text-end">RM <?php echo e(number_format($invoice->discount, 2)); ?></td></tr>
                    <tr><th>Penalty</th><td class="text-end">RM <?php echo e(number_format($invoice->penalties, 2)); ?></td></tr>
                    <tr class="table-primary"><th>Total</th><td class="text-end"><strong>RM <?php echo e(number_format($invoice->total, 2)); ?></strong></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card m4-card">
            <div class="card-header bg-white"><strong>Finance Actions</strong></div>
            <div class="card-body">
                <?php if($invoice->status === 'Finance Review'): ?>
                    <form method="POST" action="<?php echo e(route('module4.finance.invoice.approve', $invoice->invoiceID)); ?>" class="mb-2">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-success w-100" type="submit">Approve for Payment Processing</button>
                    </form>
                    <form method="POST" action="<?php echo e(route('module4.finance.invoice.reject', $invoice->invoiceID)); ?>" class="mb-3">
                        <?php echo csrf_field(); ?>
                        <label class="form-label">Reject Reason</label>
                        <textarea name="reason" class="form-control mb-2" rows="3" required></textarea>
                        <button class="btn btn-danger w-100" type="submit">Reject Invoice</button>
                    </form>
                <?php elseif($invoice->status === 'Payment Processing'): ?>
                    <form method="POST" action="<?php echo e(route('module4.finance.invoice.paid', $invoice->invoiceID)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-primary w-100" type="submit">Mark as Paid</button>
                    </form>
                    <div class="small-muted mt-2">This invoice has already been approved and is waiting for payment completion.</div>
                <?php elseif($invoice->status === 'Paid'): ?>
                    <div class="alert alert-success mb-0">
                        This invoice has been marked as Paid. No further finance action is required.
                    </div>
                <?php elseif($invoice->status === 'Rejected'): ?>
                    <div class="alert alert-danger mb-0">
                        This invoice has been rejected. No further finance action is available.
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        This invoice has not been forwarded to Finance yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.module4_layout', [
    'title' => 'KTM eDOIS - Invoice Review',
    'pageTitle' => 'Finance Invoice Review'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdois\resources\views/Module_4/finance_invoice_show.blade.php ENDPATH**/ ?>