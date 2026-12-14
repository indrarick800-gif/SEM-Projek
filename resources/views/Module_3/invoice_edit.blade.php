@extends('layouts.vendor_delivery_order_layout', [
    'title' => 'Continue Draft Invoice - ' . $invoice->getFormattedInvoiceNumber(),
    'pageTitle' => 'Continue Draft Invoice'
])

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Continue Draft Invoice</h1>
        <p class="m2-subtitle">Complete the draft invoice, then save it again or submit it for review.</p>
    </div>
    <div>
        <a href="{{ route('module3.invoice.show', $invoice->invoiceID) }}" class="btn btn-info text-white">
            <i class="bi bi-eye me-1"></i> View
        </a>
        <a href="{{ route('module3.invoice.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">Draft Invoice Form</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('module3.invoice.update', $invoice->invoiceID) }}" method="POST" enctype="multipart/form-data" id="invoiceForm">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Invoice Number -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Invoice Number</label>
                    <input type="text" class="form-control" value="{{ $invoice->getFormattedInvoiceNumber() }}" readonly>
                </div>

                <!-- Issue Date -->
                <div class="col-md-4 mb-3">
                    <label for="issueDate" class="form-label fw-bold">Issue Date <span class="text-danger">*</span></label>
                    <input type="date"
                           id="issueDate"
                           name="issueDate"
                           class="form-control @error('issueDate') is-invalid @enderror"
                           value="{{ old('issueDate', $invoice->issueDate ? $invoice->issueDate->format('Y-m-d') : date('Y-m-d')) }}"
                           required>
                    @error('issueDate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Current Status</label>
                    <input type="text" class="form-control" value="{{ $invoice->getStatusLabel() }}" readonly>
                </div>
            </div>

            <div class="row">
                <!-- Supplier -->
                <div class="col-md-6 mb-3">
                    <label for="supplierID" class="form-label fw-bold">Supplier <span class="text-danger">*</span></label>
                    <select id="supplierID" name="supplierID" class="form-select @error('supplierID') is-invalid @enderror" required>
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->supplierID }}"
                                {{ old('supplierID', $invoice->supplierID) == $supplier->supplierID ? 'selected' : '' }}>
                                {{ $supplier->supplierName }} - {{ $supplier->vendorNumber }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplierID')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Delivery Order -->
                <div class="col-md-6 mb-3">
                    <label for="DOID" class="form-label fw-bold">Delivery Order <span class="text-danger">*</span></label>
                    <select id="DOID" name="DOID" class="form-select @error('DOID') is-invalid @enderror" required>
                        <option value="">Select Approved DO</option>
                        @foreach($approvedDOs as $do)
                            <option value="{{ $do->DOID }}"
                                {{ old('DOID', $invoice->DOID) == $do->DOID ? 'selected' : '' }}>
                                {{ $do->DONumber }} - {{ optional($do->supplier)->supplierName ?? 'N/A' }}
                                (PO: {{ $do->PONumber }})
                            </option>
                        @endforeach
                    </select>
                    @error('DOID')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="2">{{ old('description', $invoice->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Financial Details -->
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="subTotal" class="form-label fw-bold">Sub Total (PO Value) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">RM</span>
                        <input type="number"
                               id="subTotal"
                               name="subTotal"
                               class="form-control @error('subTotal') is-invalid @enderror"
                               step="0.01"
                               min="0"
                               value="{{ old('subTotal', $invoice->subTotal) }}"
                               required>
                    </div>
                    @error('subTotal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label for="discount" class="form-label fw-bold">Discount (Credit Note)</label>
                    <div class="input-group">
                        <span class="input-group-text">RM</span>
                        <input type="number"
                               id="discount"
                               name="discount"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="{{ old('discount', $invoice->discount ?? 0) }}">
                    </div>
                </div>

                @php
                    $hasPenalty = old('has_penalty', ($invoice->penalties ?? 0) > 0 ? '1' : '0');
                @endphp

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Apply Penalty?</label>
                    <div class="border rounded p-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="has_penalty" id="hasPenaltyNo" value="0" {{ $hasPenalty == '0' ? 'checked' : '' }}>
                            <label class="form-check-label" for="hasPenaltyNo">No</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="has_penalty" id="hasPenaltyYes" value="1" {{ $hasPenalty == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="hasPenaltyYes">Yes</label>
                        </div>
                    </div>
                    <input type="hidden" id="penalties" name="penalties" value="{{ old('penalties', $invoice->penalties ?? 0) }}">
                    <small class="text-muted d-block mt-1">If Yes, penalty = 1% × Sub Total.</small>
                    <small class="text-muted d-block" id="penaltyPreview">Penalty: RM 0.00</small>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Tax Rate</label>
                    <div class="input-group">
                        <span class="input-group-text">%</span>
                        <input type="text" class="form-control" value="6" readonly>
                    </div>
                </div>
            </div>

            <!-- Calculation Summary -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card m3-info-box">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="label">Sub Total</div>
                                        <div class="value" id="displaySubTotal">RM 0.00</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="label">Tax (6%)</div>
                                        <div class="value" id="displayTax">RM 0.00</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="label">Deductions</div>
                                        <div class="value" id="displayDeductions">RM 0.00</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="label">Total Amount</div>
                                        <div class="value" id="displayTotal">RM 0.00</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden Fields -->
            <input type="hidden" id="tax" name="tax" value="{{ $invoice->tax }}">
            <input type="hidden" id="total" name="total" value="{{ $invoice->total }}">

            <!-- Proof of Delivery -->
            <div class="row mt-3">
                <div class="col-md-12 mb-3">
                    <label for="proofofDelivery" class="form-label fw-bold">Proof of Delivery</label>
                    @if($invoice->proofofDelivery)
                        <div class="alert alert-success py-2 mb-2">
                            <i class="bi bi-check-circle me-1"></i> Current proof of delivery has already been uploaded.
                            Upload a new file only if you want to replace it.
                        </div>
                    @endif
                    <input type="file"
                           id="proofofDelivery"
                           name="proofofDelivery"
                           class="form-control @error('proofofDelivery') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Accepted: PDF, JPG, JPEG, PNG. Max: 5MB</small>
                    @error('proofofDelivery')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('module3.invoice.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="action" value="draft" class="btn btn-outline-primary">
                    <i class="bi bi-save me-1"></i> Save as Draft
                </button>
                <button type="submit" name="action" value="submit" class="btn btn-primary">
                    <i class="bi bi-send me-1"></i> Submit for Review
                </button>
            </div>

        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate invoice totals
    function calculateInvoice() {
        var subTotal = parseFloat(document.getElementById('subTotal').value) || 0;
        var discount = parseFloat(document.getElementById('discount').value) || 0;
        var hasPenaltyInput = document.querySelector('input[name="has_penalty"]:checked');
        var hasPenalty = hasPenaltyInput && hasPenaltyInput.value === '1';
        var penalties = hasPenalty ? (subTotal * 0.01) : 0;

        var tax = subTotal * 0.06;
        var deductions = discount + penalties;
        var total = subTotal - deductions + tax;

        document.getElementById('displaySubTotal').textContent = 'RM ' + subTotal.toFixed(2);
        document.getElementById('displayTax').textContent = 'RM ' + tax.toFixed(2);
        document.getElementById('displayDeductions').textContent = 'RM ' + deductions.toFixed(2);
        document.getElementById('displayTotal').textContent = 'RM ' + total.toFixed(2);
        document.getElementById('penaltyPreview').textContent = 'Penalty: RM ' + penalties.toFixed(2);

        document.getElementById('tax').value = tax.toFixed(2);
        document.getElementById('penalties').value = penalties.toFixed(2);
        document.getElementById('total').value = total.toFixed(2);
    }

    document.getElementById('subTotal').addEventListener('input', calculateInvoice);
    document.getElementById('discount').addEventListener('input', calculateInvoice);
    document.querySelectorAll('input[name="has_penalty"]').forEach(function(input) {
        input.addEventListener('change', calculateInvoice);
    });

    calculateInvoice();
});
</script>
@endpush

@endsection
