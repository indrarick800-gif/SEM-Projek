<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice - {{ $invoice->getFormattedInvoiceNumber() }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            margin: 0;
            padding: 40px;
            background: #f5f5f5;
        }
        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 50px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .invoice-header {
            border-bottom: 3px solid #159f91;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .company-info h1 {
            font-size: 24px;
            color: #159f91;
            margin-bottom: 5px;
        }
        .company-info .subtitle {
            font-size: 14px;
            color: #555;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title .title {
            font-size: 32px;
            font-weight: bold;
            color: #159f91;
            letter-spacing: 2px;
        }
        .invoice-title .number {
            font-size: 18px;
            color: #333;
            margin-top: 5px;
        }

        .company-details {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            font-size: 12px;
            color: #555;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .company-details span {
            margin-right: 20px;
        }

        .address-section {
            display: flex;
            gap: 40px;
            margin-bottom: 30px;
        }
        .address-box {
            flex: 1;
        }
        .address-box .label {
            font-weight: bold;
            color: #159f91;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .address-box .content {
            font-size: 14px;
            line-height: 1.6;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .info-table td {
            padding: 8px 12px;
            border: 1px solid #ddd;
        }
        .info-table .label-cell {
            background: #f8f9fa;
            font-weight: bold;
            width: 25%;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 14px;
        }
        .items-table th {
            background: #159f91;
            color: #fff;
            padding: 12px 10px;
            text-align: left;
        }
        .items-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        .items-table .text-right {
            text-align: right;
        }
        .items-table .total-row {
            background: #f8f9fa;
            font-weight: bold;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }
        .status-badge-Draft { background: #6c757d; color: #fff; }
        .status-badge-Submitted { background: #0ea5e9; color: #fff; }
        .status-badge-Finance-Review { background: #f59e0b; color: #333; }
        .status-badge-Approved { background: #22c55e; color: #fff; }
        .status-badge-Paid { background: #8b5cf6; color: #fff; }
        .status-badge-Rejected { background: #ef4444; color: #fff; }

        .payment-section {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-left: 4px solid #159f91;
        }
        .payment-section h4 {
            color: #159f91;
            margin-bottom: 10px;
        }
        .payment-section .bank-details {
            font-size: 14px;
            line-height: 1.8;
        }

        .invoice-footer {
            border-top: 2px solid #159f91;
            margin-top: 30px;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #777;
        }

        .signature-section {
            display: flex;
            gap: 40px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }
        .signature-box {
            flex: 1;
        }
        .signature-box .line {
            border-bottom: 1px solid #333;
            width: 100%;
            height: 40px;
            margin-top: 10px;
        }
        .signature-box .label {
            font-size: 12px;
            color: #555;
            margin-top: 5px;
        }

        .print-actions {
            text-align: center;
            margin-bottom: 20px;
        }
        .print-actions button {
            padding: 12px 35px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-print { background: #159f91; color: #fff; }
        .btn-print:hover { background: #0e766d; }
        .btn-close { background: #6c757d; color: #fff; }
        .btn-close:hover { background: #5a6268; }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            opacity: 0.05;
            font-size: 100px;
            color: #159f91;
            font-weight: bold;
            pointer-events: none;
            z-index: -1;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .invoice-container { box-shadow: none; padding: 30px; }
            .print-actions { display: none; }
            .watermark { display: none; }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <button class="btn-print" onclick="window.print()">Print / Save PDF</button>
        <button class="btn-close" onclick="window.close()">Close</button>
    </div>

    <div class="watermark">
        @if($invoice->status == 'Draft') DRAFT @endif
        @if($invoice->status == 'Paid') PAID @endif
        @if($invoice->status == 'Rejected') REJECTED @endif
    </div>

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="header-top">
                <div class="company-info">
                    <h1>INVOICE</h1>
                    <div class="subtitle">Keretapi Tanah Melayu Berhad</div>
                </div>
                <div class="invoice-title">
                    <div class="title">INVOICE</div>
                    <div class="number">No: {{ $invoice->getFormattedInvoiceNumber() }}</div>
                </div>
            </div>
            <div class="company-details">
                <span>KTMB Headquarters, Jalan Sultan Hishamuddin, 50621 Kuala Lumpur</span>
                <span>Company Reg: 199101015631</span>
                <span>SST No: W10-1808-31002103</span>
                <span>Tel: 03-2263 1111</span>
            </div>
        </div>

        <!-- Address Section -->
        <div class="address-section">
            <div class="address-box">
                <div class="label">Bill-to</div>
                <div class="content">
                    {{ optional($invoice->supplier)->supplierName ?? 'N/A' }}
                </div>
            </div>
            <div class="address-box">
                <div class="label">Ship-to</div>
                <div class="content">
                    {{ optional($invoice->supplier)->billingAddress ?? 'N/A' }}
                </div>
            </div>
        </div>

        <!-- Invoice Information -->
        <table class="info-table">
            <tr>
                <td class="label-cell">Invoice No</td>
                <td>{{ $invoice->getFormattedInvoiceNumber() }}</td>
                <td class="label-cell">Invoice Date</td>
                <td>{{ $invoice->issueDate ? $invoice->issueDate->format('d-M-Y') : 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Customer No</td>
                <td>{{ optional($invoice->supplier)->vendorNumber ?? 'N/A' }}</td>
                <td class="label-cell">Status</td>
                <td>
                    <span class="status-badge status-badge-{{ str_replace(' ', '-', $invoice->status) }}">
                        {{ $invoice->getStatusLabel() }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="label-cell">DO Number</td>
                <td>{{ optional($invoice->deliveryOrder)->DONumber ?? 'N/A' }}</td>
                <td class="label-cell">PO Number</td>
                <td>{{ optional($invoice->deliveryOrder)->PONumber ?? 'N/A' }}</td>
            </tr>
        </table>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th style="width: 50%;">Description</th>
                    <th style="width: 10%;">UOM</th>
                    <th style="width: 15%; text-align: right;">Qty</th>
                    <th style="width: 20%; text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>{{ $invoice->description ?? optional($invoice->deliveryOrder)->DONumber ?? 'Delivery Order Items' }}</td>
                    <td>EA</td>
                    <td style="text-align: right;">1</td>
                    <td style="text-align: right;">RM {{ number_format($invoice->subTotal, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="4" style="text-align: right;">Sub Total</td>
                    <td style="text-align: right;">RM {{ number_format($invoice->subTotal, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Summary -->
        <table class="items-table" style="width: 50%; float: right;">
            <tbody>
                <tr>
                    <td style="width: 60%;">Service Tax (6%)</td>
                    <td style="text-align: right;">RM {{ number_format($invoice->tax, 2) }}</td>
                </tr>
                @if(($invoice->discount ?? 0) > 0)
                <tr>
                    <td>Discount (Credit Note)</td>
                    <td style="text-align: right;">-RM {{ number_format($invoice->discount, 2) }}</td>
                </tr>
                @endif
                @if(($invoice->penalties ?? 0) > 0)
                <tr>
                    <td>Penalty (Late Delivery - 1%)</td>
                    <td style="text-align: right;">-RM {{ number_format($invoice->penalties, 2) }}</td>
                </tr>
                @endif
                <tr style="font-weight: bold; font-size: 16px; background: #e8f5e9;">
                    <td style="border-top: 2px solid #22c55e;">TOTAL</td>
                    <td style="text-align: right; border-top: 2px solid #22c55e;">
                        RM {{ number_format($invoice->total, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div style="clear: both;"></div>

        <!-- Payment Instructions -->
        <div class="payment-section">
            <h4>Please make payment to:</h4>
            <div class="bank-details">
                <strong>Account Name:</strong> KERETAPI TANAH MELAYU BERHAD<br>
                <strong>Acc. No:</strong> 514011336586<br>
                <strong>Bank Name:</strong> Malayan Banking Bhd
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="line"></div>
                <div class="label">Authorized Signature (KTM Officer)</div>
            </div>
            <div class="signature-box">
                <div class="line"></div>
                <div class="label">Supplier Signature</div>
            </div>
            <div class="signature-box">
                <div class="line"></div>
                <div class="label">Date</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <div><strong>KTM eDOIS</strong> - Electronic Delivery Order & Invoice System</div>
            <div>Generated: {{ now()->format('d-M-Y H:i') }}</div>
            <div>This is a system-generated invoice</div>
        </div>
    </div>
</body>
</html>