<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\DeliveryOrder;
use App\Models\Supplier;
use App\Models\User;
use App\Services\APIMiddleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly APIMiddleware $apiMiddleware
    ) {}

    /**
     * Display a listing of invoices with filters
     */
    public function index(Request $request): View
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        $query = Invoice::with(['supplier', 'deliveryOrder', 'user'])
            ->where('supplierID', $supplierID);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('issueDate', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('issueDate', '<=', $request->date_to);
        }

        // Search by invoice number or supplier name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoiceNumber', 'LIKE', "%{$search}%")
                  ->orWhereHas('supplier', function ($sq) use ($search) {
                      $sq->where('supplierName', 'LIKE', "%{$search}%");
                  });
            });
        }

        $invoices = $query->orderBy('createdAt', 'desc')
            ->orderBy('invoiceNumber', 'desc')
            ->paginate(15);

        // Statistics for dashboard cards
        $statsQuery = Invoice::where('supplierID', $supplierID);

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'draft' => (clone $statsQuery)->draft()->count(),
            'submitted' => (clone $statsQuery)->submitted()->count(),
            'underReview' => (clone $statsQuery)->underReview()->count(),
            'approved' => (clone $statsQuery)->approved()->count(),
            'paid' => (clone $statsQuery)->paid()->count(),
            'rejected' => (clone $statsQuery)->rejected()->count(),
        ];

        return view('Module_3.invoice_list', compact('invoices', 'stats'));
    }

    /**
     * Show form to create a new invoice
     */
    public function create(): View|RedirectResponse
    {
        // Get the authenticated vendor
        $supplierID = (int) Auth::guard('vendor')->id();
        
        // Check vendor status from master database
        $statusCheck = $this->apiMiddleware->checkVendorStatus($supplierID);
        
        if (! $statusCheck['success'] || ! $statusCheck['allows_access']) {
            return redirect()
                ->route('vendor.profile')
                ->withErrors(['access' => 'Only active or verified vendors can create invoices.']);
        }

        // Restrict supplier selection to the authenticated vendor account.
        $suppliers = Supplier::where('supplierID', $supplierID)->get();

        // Get approved Delivery Orders without existing invoices
        $approvedDOs = DeliveryOrder::where('status', 'Approved')
            ->where('supplierID', $supplierID)
            ->whereDoesntHave('invoices', function ($query) {
                $query->whereNotIn('status', ['Rejected']);
            })
            ->orderBy('createdDate', 'desc')
            ->get();

        $invoiceNumber = Invoice::generateInvoiceNumber();

        return view('Module_3.invoice_create', compact(
            'suppliers',
            'approvedDOs',
            'invoiceNumber'
        ));
    }

    /**
     * Store a newly created invoice
     */
    public function store(Request $request): RedirectResponse
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        // Recheck master status at submission time
        $statusCheck = $this->apiMiddleware->checkVendorStatus($supplierID);

        if (! $statusCheck['success'] || ! $statusCheck['allows_access']) {
            return back()
                ->withErrors(['supplier' => 'Only active or verified vendors can submit invoices.'])
                ->withInput();
        }

        $action = $request->input('action', 'submit');

        if (!in_array($action, ['draft', 'submit'], true)) {
            return back()
                ->withErrors(['action' => 'Invalid invoice action.'])
                ->withInput();
        }

        $isDraft = $action === 'draft';

        $validated = $request->validate([
            'DOID' => [
                'required',
                'exists:deliveryorder,DOID',
            ],
            'supplierID' => [
                'required',
                'exists:supplier,supplierID',
                Rule::in([$supplierID]),
            ],
            'issueDate' => [
                'required',
                'date',
            ],
            'subTotal' => [
                'required',
                'numeric',
                'min:0',
            ],
            'discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'has_penalty' => [
                'nullable',
                'boolean',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'proofofDelivery' => [
                $isDraft ? 'nullable' : 'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        DB::beginTransaction();

        try {
            // Verify Delivery Order exists and is approved
            $deliveryOrder = DeliveryOrder::with('supplier')
                ->where('supplierID', $supplierID)
                ->findOrFail($validated['DOID']);

            if ($deliveryOrder->status !== 'Approved') {
                throw new \Exception('Only approved Delivery Orders can be invoiced.');
            }

            // The invoice table requires a KTMB customer/officer userID.
            // If the Delivery Order already has an assigned officer, reuse it.
            // Otherwise, fall back to the first active customer record from the provided ktm_edois database.
            $userID = $deliveryOrder->userID
                ?: User::where('status', 'Active')->orderBy('userID')->value('userID')
                ?: User::orderBy('userID')->value('userID');

            if (!$userID) {
                throw new \Exception('No KTMB customer/officer record exists for invoice.userID. Please import the provided ktm_edois database first.');
            }

            // Calculate amounts
            $subTotal = (float) $validated['subTotal'];
            $discount = (float) ($validated['discount'] ?? 0);
            $hasPenalty = $request->boolean('has_penalty');
            $penalties = Invoice::calculatePenalty($subTotal, $hasPenalty);
            $tax = $subTotal * Invoice::TAX_RATE;
            $total = $subTotal - $discount - $penalties + $tax;
            $invoiceNumber = Invoice::generateInvoiceNumber();

            // Handle file upload
            $proofPath = null;
            if ($request->hasFile('proofofDelivery')) {
                $proofPath = $request->file('proofofDelivery')
                    ->store('module3/invoice_proofs', 'public');
                $proofPath = 'storage/' . $proofPath;
            }

            // Create invoice
            $invoice = Invoice::create([
                'DOID' => $validated['DOID'],
                'userID' => $userID,
                'supplierID' => $supplierID,
                'issueDate' => $validated['issueDate'],
                'subTotal' => $subTotal,
                'tax' => $tax,
                'creditNote' => 0,
                'total' => $total,
                'status' => $isDraft ? 'Draft' : 'Submitted',
                'reason' => null,
                'createdAt' => now()->format('Y-m-d'),
                'description' => $validated['description'] ?? $deliveryOrder->DONumber,
                'invoiceNumber' => $invoiceNumber,
                'discount' => $discount,
                'penalties' => $penalties,
                'proofofDelivery' => $proofPath,
            ]);

            // Recalculate total to ensure consistency
            $invoice->calculateTotal();

            // Create notification if submitted
            if (!$isDraft) {
                $this->createNotification(
                    'Invoice ' . $invoice->getFormattedInvoiceNumber() . ' has been submitted for review.',
                    $supplierID
                );
            }

            DB::commit();

            $message = $isDraft
                ? 'Invoice saved as draft successfully.'
                : 'Invoice submitted successfully.';

            return redirect()
                ->route('module3.invoice.show', $invoice->invoiceID)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display a specific invoice
     */
    public function show(int $id): View
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        $invoice = Invoice::with(['supplier', 'deliveryOrder', 'user'])
            ->where('supplierID', $supplierID)
            ->findOrFail($id);

        return view('Module_3.invoice_show', compact('invoice'));
    }

    /**
     * Show form to edit an invoice
     */
    public function edit(int $id): View|RedirectResponse
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        // Check master status
        $statusCheck = $this->apiMiddleware->checkVendorStatus($supplierID);
        if (! $statusCheck['success'] || ! $statusCheck['allows_access']) {
            return redirect()
                ->route('vendor.profile')
                ->withErrors(['access' => 'Only active or verified vendors can edit invoices.']);
        }

        $invoice = Invoice::with(['supplier', 'deliveryOrder'])
            ->where('supplierID', $supplierID)
            ->findOrFail($id);

        if (!$invoice->isEditable()) {
            return redirect()
                ->route('module3.invoice.index')
                ->with('error', 'This invoice cannot be edited.');
        }

        $suppliers = Supplier::where('supplierID', $supplierID)->get();

        $approvedDOs = DeliveryOrder::where('status', 'Approved')
            ->where('supplierID', $supplierID)
            ->whereDoesntHave('invoices', function ($query) use ($id) {
                $query->where('invoiceID', '!=', $id)
                      ->whereNotIn('status', ['Rejected']);
            })
            ->orderBy('createdDate', 'desc')
            ->get();

        return view('Module_3.invoice_edit', compact('invoice', 'suppliers', 'approvedDOs'));
    }

    /**
     * Update a draft invoice or submit it for review.
     * Vendors cannot update Module 4/admin statuses from this method.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        // Recheck master status
        $statusCheck = $this->apiMiddleware->checkVendorStatus($supplierID);
        if (! $statusCheck['success'] || ! $statusCheck['allows_access']) {
            return redirect()
                ->route('vendor.profile')
                ->withErrors(['access' => 'Only active or verified vendors can update invoices.']);
        }

        $invoice = Invoice::where('supplierID', $supplierID)->findOrFail($id);

        if (!$invoice->isEditable()) {
            return redirect()
                ->route('module3.invoice.index')
                ->with('error', 'This invoice cannot be updated.');
        }

        $action = $request->input('action', 'draft');

        if (!in_array($action, ['draft', 'submit'], true)) {
            return back()
                ->withErrors(['action' => 'Invalid invoice action. Vendors can only save a draft or submit an invoice.'])
                ->withInput();
        }

        $isDraft = $action === 'draft';
        $proofRule = (!$isDraft && empty($invoice->proofofDelivery)) ? 'required' : 'nullable';

        $validated = $request->validate([
            'DOID' => [
                'required',
                'exists:deliveryorder,DOID',
            ],
            'supplierID' => [
                'required',
                'exists:supplier,supplierID',
                Rule::in([$supplierID]),
            ],
            'issueDate' => [
                'required',
                'date',
            ],
            'subTotal' => [
                'required',
                'numeric',
                'min:0',
            ],
            'discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'has_penalty' => [
                'nullable',
                'boolean',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'proofofDelivery' => [
                $proofRule,
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        DB::beginTransaction();

        try {
            // Verify Delivery Order
            $deliveryOrder = DeliveryOrder::where('supplierID', $supplierID)
                ->findOrFail($validated['DOID']);
                
            if ($deliveryOrder->status !== 'Approved') {
                throw new \Exception('Only approved Delivery Orders can be invoiced.');
            }

            // Calculate amounts
            $subTotal = (float) $validated['subTotal'];
            $discount = (float) ($validated['discount'] ?? 0);
            $hasPenalty = $request->boolean('has_penalty');
            $penalties = Invoice::calculatePenalty($subTotal, $hasPenalty);
            $tax = $subTotal * Invoice::TAX_RATE;
            $total = $subTotal - $discount - $penalties + $tax;

            // Handle file upload
            $proofPath = $invoice->proofofDelivery;
            if ($request->hasFile('proofofDelivery')) {
                if ($invoice->proofofDelivery && file_exists(public_path($invoice->proofofDelivery))) {
                    unlink(public_path($invoice->proofofDelivery));
                }
                $proofPath = $request->file('proofofDelivery')
                    ->store('module3/invoice_proofs', 'public');
                $proofPath = 'storage/' . $proofPath;
            }

            // Vendor workflow: a vendor can only keep the invoice as Draft or submit it.
            // Module 4/admin will handle Finance Review, Approved, Rejected, and Paid statuses later.
            $status = $isDraft ? 'Draft' : 'Submitted';
            $reason = null;

            if (!$isDraft && empty($proofPath)) {
                throw new \Exception('Proof of Delivery is required before submitting the invoice.');
            }

            // Update invoice
            $invoice->update([
                'DOID' => $validated['DOID'],
                'supplierID' => $supplierID,
                'issueDate' => $validated['issueDate'],
                'subTotal' => $subTotal,
                'tax' => $tax,
                'total' => $total,
                'status' => $status,
                'reason' => $reason,
                'description' => $validated['description'] ?? $invoice->description,
                'discount' => $discount,
                'penalties' => $penalties,
                'proofofDelivery' => $proofPath,
            ]);

            // Recalculate total
            $invoice->calculateTotal();

            // Create notification only when the vendor submits the draft invoice.
            if (!$isDraft) {
                $this->createNotification(
                    'Invoice ' . $invoice->getFormattedInvoiceNumber() . ' has been submitted for review.',
                    $invoice->supplierID
                );
            }

            DB::commit();

            $message = $isDraft
                ? 'Invoice draft updated successfully.'
                : 'Invoice submitted successfully.';

            return redirect()
                ->route('module3.invoice.show', $invoice->invoiceID)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Delete a draft invoice.
     * Submitted invoices are not editable by vendors and cannot be moved back to draft.
     */
    public function destroy(int $id): RedirectResponse
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        $invoice = Invoice::where('supplierID', $supplierID)->findOrFail($id);

        if (!$invoice->isEditable()) {
            return redirect()
                ->route('module3.invoice.index')
                ->with('error', 'Only draft invoices can be deleted by vendors.');
        }

        $invoice->delete();

        return redirect()
            ->route('module3.invoice.index')
            ->with('success', 'Draft invoice deleted successfully.');
    }

    /**
     * Preview invoice as PDF
     */
    public function previewPdf(int $id): View
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        $invoice = Invoice::with(['supplier', 'deliveryOrder'])
            ->where('supplierID', $supplierID)
            ->findOrFail($id);
            
        return view('Module_3.invoice_preview', compact('invoice'));
    }

    /**
     * Export invoices as CSV
     */
    public function exportCsv()
    {
        $supplierID = (int) Auth::guard('vendor')->id();

        $invoices = Invoice::with(['supplier', 'deliveryOrder'])
            ->where('supplierID', $supplierID)
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=invoices_' . date('Y-m-d') . '.csv',
        ];

        $columns = [
            'Invoice Number', 'Issue Date', 'Supplier', 'DO Number',
            'Sub Total', 'Tax (6%)', 'Discount', 'Penalties', 'Total', 'Status'
        ];

        $callback = function() use ($invoices, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->getFormattedInvoiceNumber(),
                    $invoice->issueDate ? $invoice->issueDate->format('d/m/Y') : '',
                    $invoice->supplier->supplierName ?? '',
                    $invoice->deliveryOrder->DONumber ?? '',
                    number_format($invoice->subTotal, 2),
                    number_format($invoice->tax, 2),
                    number_format($invoice->discount ?? 0, 2),
                    number_format($invoice->penalties ?? 0, 2),
                    number_format($invoice->total, 2),
                    $invoice->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Create a system notification
     */
    private function createNotification(string $content, int $supplierID): void
    {
        try {
            if (!Schema::hasTable('notification')) {
                return;
            }

            DB::table('notification')->insert([
                'supplierID' => $supplierID,
                'userID' => null,
                'type' => 'Invoice',
                'content' => $content,
                'status' => 'Unread',
                'createdAt' => now(),
            ]);
        } catch (\Exception $e) {
            // Log error but don't stop execution
            \Log::error('Failed to create notification: ' . $e->getMessage());
        }
    }
}