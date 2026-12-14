<?php $__env->startSection('content'); ?>

<h1 class="m2-page-title">Continue Delivery Order Draft</h1>

<p class="m2-subtitle">
    Complete the saved Delivery Order information, save it again as a draft,
    or submit it for review.
</p>

<div class="card shadow border-0">

    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">
            Edit Delivery Order Draft
        </h6>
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

        
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <form
            action="<?php echo e(route(
                'module2.do-delivering.do.update',
                $deliveryOrder->DOID
            )); ?>"
            method="POST"
            enctype="multipart/form-data"
        >

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="row">

                
                <div class="col-md-6 mb-3">

                    <label for="DONumber" class="form-label fw-bold">
                        DO Number
                    </label>

                    <input
                        type="text"
                        id="DONumber"
                        name="DONumber"
                        class="form-control <?php $__errorArgs = ['DONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('DONumber', $deliveryOrder->DONumber)); ?>"
                        placeholder="Example: DO-1001"
                        maxlength="10"
                    >

                    <?php $__errorArgs = ['DONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                
                <div class="col-md-6 mb-3">

                    <label for="PONumber" class="form-label fw-bold">
                        PO Number
                    </label>

                    <input
                        type="text"
                        id="PONumber"
                        name="PONumber"
                        class="form-control <?php $__errorArgs = ['PONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('PONumber', $deliveryOrder->PONumber)); ?>"
                        placeholder="Example: PO-1001"
                        maxlength="80"
                    >

                    <small class="text-muted">
                        The PO Number must exist in the purchaseorder table
                        and belong to your supplier account.
                    </small>

                    <?php $__errorArgs = ['PONumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                
                <div class="col-md-12 mb-3">

                    <label class="form-label fw-bold">
                        Supplier
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?php echo e($supplier->supplierName); ?>

                            | Vendor No: <?php echo e($supplier->vendorNumber); ?>

                            | Status: <?php echo e($supplier->status); ?>"
                        readonly
                    >

                    <small class="text-muted">
                        The supplier is automatically linked to the currently
                        logged-in vendor account.
                    </small>

                </div>

                
                <div class="col-md-12 mb-3">

                    <label for="projectReference" class="form-label fw-bold">
                        Project Reference
                    </label>

                    <input
                        type="text"
                        id="projectReference"
                        name="projectReference"
                        class="form-control <?php $__errorArgs = ['projectReference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old(
                            'projectReference',
                            $deliveryOrder->projectReference
                        )); ?>"
                        placeholder="Example: PRJ-2026-001"
                        maxlength="50"
                    >

                    <?php $__errorArgs = ['projectReference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-bold">
                        DO Document
                    </label>

                    <?php if(!empty($deliveryOrder->DOLink)): ?>
                        <div class="alert alert-light border mb-2">

                            <span class="d-block mb-1">
                                Current DO document:
                            </span>

                            <a
                                href="<?php echo e(route('module2.do-delivering.document', $deliveryOrder->DOID)); ?>"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-sm btn-outline-primary"
                            >
                                View Current DO Document
                            </a>

                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning py-2">
                            No DO document has been uploaded.
                        </div>
                    <?php endif; ?>

                    <input
                        type="file"
                        id="DO_file"
                        name="DO_file"
                        class="form-control <?php $__errorArgs = ['DO_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    <small class="text-muted">
                        Leave this empty to keep the existing document.
                        Upload a new file only when you want to replace it.
                        Accepted: PDF, JPG, JPEG, PNG. Maximum: 4MB.
                    </small>

                    <?php $__errorArgs = ['DO_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

                
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-bold">
                        Proof of Delivery
                    </label>

                    <?php if(!empty($deliveryOrder->proofLink)): ?>
                        <div class="alert alert-light border mb-2">

                            <span class="d-block mb-1">
                                Current proof of delivery:
                            </span>

                            <a
                                href="<?php echo e(route('module2.do-delivering.proof', $deliveryOrder->DOID)); ?>"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-sm btn-outline-primary"
                            >
                                View Current Proof
                            </a>

                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning py-2">
                            No proof of delivery has been uploaded.
                        </div>
                    <?php endif; ?>

                    <input
                        type="file"
                        id="Proof_file"
                        name="Proof_file"
                        class="form-control <?php $__errorArgs = ['Proof_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    <small class="text-muted">
                        Leave this empty to keep the existing document.
                        Upload a new file only when you want to replace it.
                        Accepted: PDF, JPG, JPEG, PNG. Maximum: 4MB.
                    </small>

                    <?php $__errorArgs = ['Proof_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

            </div>

            <div class="alert alert-info mt-3">

                <strong>Save as Draft:</strong>
                The Delivery Order remains editable.

                <br>

                <strong>Submit DO:</strong>
                The status changes to Submitted and the Delivery Order
                can no longer be edited as a draft.

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a
                    href="<?php echo e(route('module2.do-delivering.index')); ?>"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    name="action"
                    value="draft"
                    class="btn btn-outline-primary"
                >
                    Save as Draft
                </button>

                <button
                    type="submit"
                    name="action"
                    value="submit"
                    class="btn btn-primary"
                >
                    Submit DO
                </button>

            </div>

        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vendor_delivery_order_layout', [
    'title' => 'Continue Delivery Order Draft',
    'pageTitle' => 'Continue Delivery Order Draft'
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ktmEdois\resources\views/Module_2/vendor_do_edit.blade.php ENDPATH**/ ?>