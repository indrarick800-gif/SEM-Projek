<?php $__env->startSection('content'); ?>

<h1 class="m2-page-title">Submit Delivery Order</h1>
<p class="m2-subtitle">Upload delivery order document and proof of delivery.</p>

<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">Delivery Order Form</h6>
    </div>

    <div class="card-body">

        
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('module2.do-delivering.do.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="row">

                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">DO Number</label>
                    <input type="text"
                           name="DONumber"
                           class="form-control <?php $__errorArgs = ['DONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('DONumber')); ?>"
                           placeholder="Example: DO-1001"
                           maxlength="10"
                           required>

                    <?php $__errorArgs = ['DONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">PO Number</label>
                    <input type="text"
                           name="PONumber"
                           class="form-control <?php $__errorArgs = ['PONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('PONumber')); ?>"
                           placeholder="Example: PO-1001"
                           maxlength="80"
                           required>

                    <small class="text-muted">
                        The PO Number must already exist in the purchaseorder table.
                    </small>

                    <?php $__errorArgs = ['PONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Supplier</label>
                    <input type="text"
                           class="form-control"
                           value="<?php echo e($supplier->supplierName); ?> | Vendor No: <?php echo e($supplier->vendorNumber); ?> | Status: <?php echo e($supplier->status); ?>"
                           readonly>
                    <small class="text-muted">
                        The supplier is automatically linked to the currently logged-in vendor account.
                    </small>
                </div>

                
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Project Reference</label>
                    <input type="text"
                           name="projectReference"
                           class="form-control <?php $__errorArgs = ['projectReference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('projectReference')); ?>"
                           placeholder="Example: PRJ-2026-001"
                           maxlength="50"
                           required>

                    <?php $__errorArgs = ['projectReference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">DO Document</label>
                    <input type="file"
                           name="DO_file"
                           class="form-control <?php $__errorArgs = ['DO_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <small class="text-muted">Accepted: PDF, JPG, JPEG, PNG. Max: 4MB</small>

                    <?php $__errorArgs = ['DO_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Proof of Delivery</label>
                    <input type="file"
                           name="Proof_file"
                           class="form-control <?php $__errorArgs = ['Proof_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <small class="text-muted">Accepted: PDF, JPG, JPEG, PNG. Max: 4MB</small>

                    <?php $__errorArgs = ['Proof_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

            </div>

            <div class="alert alert-info mt-3">
                After submission, the Delivery Order status will become
                <strong>Submitted</strong>.
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
    <a href="<?php echo e(route('module2.do-delivering.index')); ?>" class="btn btn-secondary">
        Cancel
    </a>

    <button type="submit"
            name="action"
            value="draft"
            class="btn btn-outline-primary">
        Save as Draft
    </button>

    <button type="submit"
            name="action"
            value="submit"
            class="btn btn-primary">
        Submit DO
    </button>
</div>

        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vendor_delivery_order_layout', [
    'title' => 'Submit Delivery Order',
    'pageTitle' => 'Submit Delivery Order'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdois\resources\views/Module_2/vendor_do_create.blade.php ENDPATH**/ ?>