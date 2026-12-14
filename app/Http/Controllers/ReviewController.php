<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReviewController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function moduleHome(): RedirectResponse
    {
        $user = $this->currentUser();
        $role = strtolower((string) ($user->role ?? ''));

        if ($role === 'admin') {
            return redirect()->route('module4.admin.dashboard');
        }

        if ($role === 'finance') {
            return redirect()->route('module4.finance.invoices');
        }

        return redirect()->route('module4.officer.tasks');
    }

    public function adminDashboard(Request $request): View
    {
        // Only Admin can access the Assign Reviewer dashboard.
        $this->requireRoles(['Admin']);

        $query = DeliveryOrder::with(['supplier', 'customer'])
            ->whereIn('status', ['Submitted', 'Under Review', 'Approved', 'Rejected']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('DONumber', 'like', "%{$search}%")
                    ->orWhere('PONumber', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('supplierName', 'like', "%{$search}%")
                            ->orWhere('companyName', 'like', "%{$search}%");
                    });
            });
        }

        $deliveryOrders = $query->orderBy('createdDate', 'desc')->paginate(10);

        // Admin can only assign review tasks to active KTMB Officers.
        // Officers cannot assign reviewers, and Admin is not listed as reviewer here.
        $officers = User::where('status', 'Active')
            ->where('role', 'Officer')
            ->orderBy('name')
            ->get();

        $stats = [
            'submitted' => DeliveryOrder::where('status', 'Submitted')->count(),
            'underReview' => DeliveryOrder::where('status', 'Under Review')->count(),
            'approved' => DeliveryOrder::where('status', 'Approved')->count(),
            'rejected' => DeliveryOrder::where('status', 'Rejected')->count(),
        ];

        return view('Module_4.admin_dashboard', compact('deliveryOrders', 'officers', 'stats'));
    }

    public function assignOfficer(Request $request, int $id): RedirectResponse
    {
        // Security check: only Admin can assign reviewer, even if someone tries to call this route manually.
        $this->requireRoles(['Admin']);

        $validated = $request->validate([
            'userID' => ['required', 'integer', 'exists:customer,userID'],
        ]);

        $deliveryOrder = DeliveryOrder::with('supplier')->findOrFail($id);

        if (! empty($deliveryOrder->userID)) {
            return back()->with('error', 'This Delivery Order has already been assigned to a reviewer.');
        }

        $officer = User::where('status', 'Active')
            ->where('role', 'Officer')
            ->findOrFail($validated['userID']);

        $deliveryOrder->userID = $officer->userID;
        $deliveryOrder->status = 'Under Review';
        $deliveryOrder->reason = null;
        $deliveryOrder->save();

        $auditMessage = 'Delivery Order ' . $deliveryOrder->DONumber . ' has been assigned to ' . $this->userDisplayName($officer) . ' for review.';

        [$officerSubject, $officerMessage] = $this->buildDoAssignmentEmail($deliveryOrder, $officer);

        $this->notificationService->notifyUser(
            user: $officer,
            supplierContext: $deliveryOrder->supplier,
            subject: $officerSubject,
            message: $officerMessage,
            type: 'Reviewer Assignment'
        );

        if ($deliveryOrder->supplier) {
            [$supplierSubject, $supplierMessage] = $this->buildDoUnderReviewEmail($deliveryOrder, $officer);

            $this->notificationService->notifySupplier(
                supplier: $deliveryOrder->supplier,
                subject: $supplierSubject,
                message: $supplierMessage,
                type: 'Delivery Order',
                userID: $officer->userID
            );
        }

        $this->createAuditLog('ASSIGN_REVIEWER', $auditMessage, 'DeliveryOrder:' . $deliveryOrder->DOID);

        return back()->with('success', 'Reviewer assigned successfully.');
    }

    public function officerTasks(Request $request): View
    {
        $this->requireRoles(['Admin', 'Officer']);

        $user = $this->currentUser();

        $query = DeliveryOrder::with(['supplier', 'invoices'])
            ->whereIn('status', ['Submitted', 'Under Review', 'Approved', 'Rejected']);

        if (strcasecmp((string) $user->role, 'Admin') !== 0) {
            $query->where('userID', $user->userID);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('DONumber', 'like', "%{$search}%")
                    ->orWhere('PONumber', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('supplierName', 'like', "%{$search}%")
                            ->orWhere('companyName', 'like', "%{$search}%");
                    });
            });
        }

        $tasks = $query->orderBy('createdDate', 'desc')->paginate(10);

        return view('Module_4.officer_tasks', compact('tasks'));
    }

    public function reviewDO(int $id): View
    {
        $this->requireRoles(['Admin', 'Officer']);

        $deliveryOrder = DeliveryOrder::with(['supplier', 'customer', 'invoices'])->findOrFail($id);
        $this->ensureAssignedOrAdmin($deliveryOrder);

        return view('Module_4.do_review', compact('deliveryOrder'));
    }

    public function openDODocument(int $id)
    {
        $this->requireRoles(['Admin', 'Officer']);

        $deliveryOrder = DeliveryOrder::findOrFail($id);
        $this->ensureAssignedOrAdmin($deliveryOrder);

        return $this->streamStoredFile($deliveryOrder->DOLink, 'Delivery Order document');
    }

    public function openDOProof(int $id)
    {
        $this->requireRoles(['Admin', 'Officer']);

        $deliveryOrder = DeliveryOrder::findOrFail($id);
        $this->ensureAssignedOrAdmin($deliveryOrder);

        return $this->streamStoredFile($deliveryOrder->proofLink, 'Proof of Delivery');
    }

    public function pendingDO(int $id): RedirectResponse
    {
        $this->requireRoles(['Admin', 'Officer']);

        $deliveryOrder = DeliveryOrder::with('supplier')->findOrFail($id);
        $this->ensureAssignedOrAdmin($deliveryOrder);

        $deliveryOrder->status = 'Under Review';
        $deliveryOrder->reason = null;
        $deliveryOrder->save();

        $this->createAuditLog(
            'UNDER_REVIEW',
            'Delivery Order ' . $deliveryOrder->DONumber . ' marked as Under Review.',
            'DeliveryOrder:' . $deliveryOrder->DOID
        );

        if ($deliveryOrder->supplier) {
            [$subject, $message] = $this->buildDoUnderReviewEmail($deliveryOrder, $this->currentUser());

            $this->notificationService->notifySupplier(
                $deliveryOrder->supplier,
                $subject,
                $message,
                'Delivery Order',
                $this->currentUser()->userID
            );
        }

        return back()->with('success', 'Delivery Order marked as Under Review.');
    }

    public function approveDO(int $id): RedirectResponse
    {
        $this->requireRoles(['Admin', 'Officer']);

        $deliveryOrder = DeliveryOrder::with('supplier')->findOrFail($id);
        $this->ensureAssignedOrAdmin($deliveryOrder);

        $deliveryOrder->status = 'Approved';
        $deliveryOrder->reason = null;
        $deliveryOrder->save();

        $this->createAuditLog(
            'APPROVE_DO',
            'Approved Delivery Order ' . $deliveryOrder->DONumber . '.',
            'DeliveryOrder:' . $deliveryOrder->DOID
        );

        if ($deliveryOrder->supplier) {
            [$subject, $message] = $this->buildDoApprovedEmail($deliveryOrder, $this->currentUser());

            $this->notificationService->notifySupplier(
                $deliveryOrder->supplier,
                $subject,
                $message,
                'Delivery Order',
                $this->currentUser()->userID
            );
        }

        return back()->with('success', 'Delivery Order approved successfully.');
    }

    public function rejectDO(Request $request, int $id): RedirectResponse
    {
        $this->requireRoles(['Admin', 'Officer']);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $deliveryOrder = DeliveryOrder::with('supplier')->findOrFail($id);
        $this->ensureAssignedOrAdmin($deliveryOrder);

        $deliveryOrder->status = 'Rejected';
        $deliveryOrder->reason = $validated['reason'];
        $deliveryOrder->save();

        $this->createAuditLog(
            'REJECT_DO',
            'Rejected Delivery Order ' . $deliveryOrder->DONumber . '. Reason: ' . $validated['reason'],
            'DeliveryOrder:' . $deliveryOrder->DOID
        );

        if ($deliveryOrder->supplier) {
            [$subject, $message] = $this->buildDoRejectedEmail($deliveryOrder, $validated['reason'], $this->currentUser());

            $this->notificationService->notifySupplier(
                $deliveryOrder->supplier,
                $subject,
                $message,
                'Delivery Order',
                $this->currentUser()->userID
            );
        }

        return back()->with('success', 'Delivery Order rejected successfully.');
    }

    public function forwardToFinance(int $id): RedirectResponse
    {
        $this->requireRoles(['Admin', 'Officer']);

        $deliveryOrder = DeliveryOrder::with(['supplier', 'invoices'])->findOrFail($id);
        $this->ensureAssignedOrAdmin($deliveryOrder);

        if ($deliveryOrder->status !== 'Approved') {
            return back()->with('error', 'Only approved Delivery Orders can be forwarded to Finance.');
        }

        $invoice = $deliveryOrder->invoices()
            ->where('status', 'Submitted')
            ->orderBy('createdAt', 'desc')
            ->first();

        if (! $invoice) {
            return back()->with('error', 'No submitted invoice is linked to this Delivery Order.');
        }

        $invoice->status = 'Finance Review';
        $invoice->userID = $this->currentUser()->userID;
        $invoice->reason = null;
        $invoice->save();

        $auditMessage = 'Invoice ' . $this->invoiceNumber($invoice) . ' for Delivery Order ' . $deliveryOrder->DONumber . ' has been forwarded to Finance.';

        $this->createAuditLog('FORWARD_TO_FINANCE', $auditMessage, 'Invoice:' . $invoice->invoiceID);

        if ($deliveryOrder->supplier) {
            [$supplierSubject, $supplierMessage] = $this->buildInvoiceForwardedSupplierEmail($invoice, $deliveryOrder);

            $this->notificationService->notifySupplier(
                $deliveryOrder->supplier,
                $supplierSubject,
                $supplierMessage,
                'Invoice',
                $this->currentUser()->userID
            );
        }

        $financeUsers = User::where('status', 'Active')->where('role', 'Finance')->get();
        foreach ($financeUsers as $financeUser) {
            [$financeSubject, $financeMessage] = $this->buildInvoiceFinanceTaskEmail($invoice, $deliveryOrder, $financeUser);

            $this->notificationService->notifyUser(
                $financeUser,
                $deliveryOrder->supplier,
                $financeSubject,
                $financeMessage,
                'Finance Review'
            );
        }

        return back()->with('success', 'Invoice forwarded to Finance successfully.');
    }

    public function financeInvoiceList(Request $request): View
    {
        $this->requireRoles(['Admin', 'Finance']);

        $query = Invoice::with(['supplier', 'deliveryOrder'])
            ->whereIn('status', ['Finance Review', 'Payment Processing', 'Paid', 'Rejected']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoiceNumber', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('supplierName', 'like', "%{$search}%")
                            ->orWhere('companyName', 'like', "%{$search}%");
                    })
                    ->orWhereHas('deliveryOrder', function ($doQuery) use ($search) {
                        $doQuery->where('DONumber', 'like', "%{$search}%");
                    });
            });
        }

        $invoices = $query->orderBy('createdAt', 'desc')->paginate(10);

        $stats = [
            'financeReview' => Invoice::where('status', 'Finance Review')->count(),
            'paymentProcessing' => Invoice::where('status', 'Payment Processing')->count(),
            'paid' => Invoice::where('status', 'Paid')->count(),
            'rejected' => Invoice::where('status', 'Rejected')->count(),
        ];

        return view('Module_4.finance_invoice_list', compact('invoices', 'stats'));
    }

    public function financeInvoiceShow(int $id): View
    {
        $this->requireRoles(['Admin', 'Finance']);

        $invoice = Invoice::with(['supplier', 'deliveryOrder'])->findOrFail($id);

        return view('Module_4.finance_invoice_show', compact('invoice'));
    }

    public function financeApprove(int $id): RedirectResponse
    {
        $this->requireRoles(['Admin', 'Finance']);

        $invoice = Invoice::with(['supplier', 'deliveryOrder'])->findOrFail($id);

        if ($invoice->status !== 'Finance Review') {
            return back()->with('error', 'Only invoices under Finance Review can be approved.');
        }

        $invoice->status = 'Payment Processing';
        $invoice->userID = $this->currentUser()->userID;
        $invoice->reason = null;
        $invoice->save();

        $auditMessage = 'Invoice ' . $this->invoiceNumber($invoice) . ' has been approved and moved to Payment Processing.';

        $this->createAuditLog('FINANCE_APPROVE', $auditMessage, 'Invoice:' . $invoice->invoiceID);

        if ($invoice->supplier) {
            [$subject, $message] = $this->buildInvoiceApprovedEmail($invoice);

            $this->notificationService->notifySupplier(
                $invoice->supplier,
                $subject,
                $message,
                'Invoice',
                $this->currentUser()->userID
            );
        }

        return back()->with('success', 'Invoice approved for payment processing.');
    }

    public function financeReject(Request $request, int $id): RedirectResponse
    {
        $this->requireRoles(['Admin', 'Finance']);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $invoice = Invoice::with(['supplier', 'deliveryOrder'])->findOrFail($id);

        if ($invoice->status !== 'Finance Review') {
            return back()->with('error', 'Only invoices under Finance Review can be rejected.');
        }

        $invoice->status = 'Rejected';
        $invoice->userID = $this->currentUser()->userID;
        $invoice->reason = $validated['reason'];
        $invoice->save();

        $auditMessage = 'Invoice ' . $this->invoiceNumber($invoice) . ' has been rejected. Reason: ' . $validated['reason'];

        $this->createAuditLog('FINANCE_REJECT', $auditMessage, 'Invoice:' . $invoice->invoiceID);

        if ($invoice->supplier) {
            [$subject, $message] = $this->buildInvoiceRejectedEmail($invoice, $validated['reason']);

            $this->notificationService->notifySupplier(
                $invoice->supplier,
                $subject,
                $message,
                'Invoice',
                $this->currentUser()->userID
            );
        }

        return back()->with('success', 'Invoice rejected successfully.');
    }

    public function financeMarkPaid(int $id): RedirectResponse
    {
        $this->requireRoles(['Admin', 'Finance']);

        $invoice = Invoice::with(['supplier', 'deliveryOrder'])->findOrFail($id);

        if ($invoice->status !== 'Payment Processing') {
            return back()->with('error', 'Only invoices in Payment Processing can be marked as Paid.');
        }

        $invoice->status = 'Paid';
        $invoice->userID = $this->currentUser()->userID;
        $invoice->reason = null;
        $invoice->save();

        $auditMessage = 'Invoice ' . $this->invoiceNumber($invoice) . ' has been marked as Paid.';

        $this->createAuditLog('MARK_PAID', $auditMessage, 'Invoice:' . $invoice->invoiceID);

        if ($invoice->supplier) {
            [$subject, $message] = $this->buildInvoicePaidEmail($invoice);

            $this->notificationService->notifySupplier(
                $invoice->supplier,
                $subject,
                $message,
                'Invoice',
                $this->currentUser()->userID
            );
        }

        return back()->with('success', 'Invoice marked as paid successfully.');
    }

    public function notifications(): View
    {
        $this->requireRoles(['Admin', 'Officer', 'Finance']);

        $notifications = DB::table('notification')
            ->leftJoin('supplier', 'notification.supplierID', '=', 'supplier.supplierID')
            ->leftJoin('customer', 'notification.userID', '=', 'customer.userID')
            ->select('notification.*', 'supplier.supplierName', 'supplier.companyName', 'customer.name as userName')
            ->orderByDesc('notification.createdAt')
            ->paginate(15);

        return view('Module_4.notifications', compact('notifications'));
    }

    public function showAuditLog(Request $request): View
    {
        $this->requireRoles(['Admin', 'Officer', 'Finance']);

        $query = DB::table('auditlog')
            ->leftJoin('customer', 'auditlog.userID', '=', 'customer.userID')
            ->select('auditlog.*', 'customer.name as userName', 'customer.username as customerUsername')
            ->orderByDesc('auditlog.timeStamp');

        if ($request->filled('action')) {
            $query->where('auditlog.action', 'like', '%' . $request->action . '%');
        }

        $logs = $query->paginate(15);

        return view('Module_4.audit_log', compact('logs'));
    }

    public function downloadAuditCsv(): StreamedResponse
    {
        $this->requireRoles(['Admin', 'Officer', 'Finance']);

        $fileName = 'review_approval_audit_log_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Timestamp', 'Username', 'Module', 'Action', 'Description', 'Affected Record', 'Status']);

            DB::table('auditlog')
                ->leftJoin('customer', 'auditlog.userID', '=', 'customer.userID')
                ->select('auditlog.*', 'customer.username as customerUsername')
                ->orderBy('auditlog.timeStamp')
                ->chunk(100, function ($logs) use ($handle) {
                    foreach ($logs as $log) {
                        fputcsv($handle, [
                            $log->timeStamp ?? '',
                            $log->username ?? $log->customerUsername ?? '',
                            $log->module ?? 'Internal Review & Approval',
                            $log->action ?? '',
                            $log->description ?? $log->action ?? '',
                            $log->affectedRecord ?? '',
                            $log->status ?? 'Success',
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    private function streamStoredFile(?string $storedPath, string $label)
    {
        $storedPath = trim((string) $storedPath);

        if ($storedPath === '') {
            return response($label . ' has not been uploaded.', 404);
        }

        $normalisedPath = str_replace('\\', '/', urldecode($storedPath));
        $normalisedPath = ltrim($normalisedPath, '/');

        if (str_contains($normalisedPath, '..')) {
            abort(403, 'Invalid file path.');
        }

        $pathWithoutPrefix = preg_replace('#^(storage/|public/)#', '', $normalisedPath);

        $candidatePaths = array_unique([
            public_path($normalisedPath),
            public_path('storage/' . $pathWithoutPrefix),
            storage_path('app/public/' . $pathWithoutPrefix),
            storage_path('app/' . $pathWithoutPrefix),
        ]);

        foreach ($candidatePaths as $candidatePath) {
            if (is_file($candidatePath)) {
                return response()->file($candidatePath);
            }
        }

        return response(
            $label . ' was not found on the server. Saved database path: ' . $storedPath .
            '. Please make sure the file exists in storage/app/public/' . $pathWithoutPrefix .
            ' or run php artisan storage:link.',
            404
        );
    }

    private function currentUser(): User
    {
        /** @var User|null $user */
        $user = Auth::guard('web')->user();

        if (! $user) {
            abort(401, 'Please login as KTMB user.');
        }

        return $user;
    }

    private function requireRoles(array $allowedRoles): void
    {
        $user = $this->currentUser();

        foreach ($allowedRoles as $role) {
            if (strcasecmp((string) $user->role, $role) === 0) {
                return;
            }
        }

        abort(403, 'You are not allowed to access this review and approval function.');
    }

    private function ensureAssignedOrAdmin(DeliveryOrder $deliveryOrder): void
    {
        $user = $this->currentUser();

        if (strcasecmp((string) $user->role, 'Admin') === 0) {
            return;
        }

        if ((int) $deliveryOrder->userID === (int) $user->userID) {
            return;
        }

        abort(403, 'This Delivery Order is not assigned to you.');
    }

    /**
     * Get a clean supplier/vendor name for professional email greetings.
     */
    private function supplierDisplayName(?Supplier $supplier): string
    {
        if (! $supplier) {
            return 'Vendor';
        }

        return $supplier->supplierName
            ?? $supplier->companyName
            ?? $supplier->username
            ?? 'Vendor';
    }

    /**
     * Get a clean KTMB user name for professional email greetings.
     */
    private function userDisplayName(?User $user): string
    {
        if (! $user) {
            return 'KTMB Officer';
        }

        return $user->name
            ?? $user->username
            ?? 'KTMB Officer';
    }

    /**
     * Safely format invoice number.
     */
    private function invoiceNumber(Invoice $invoice): string
    {
        if (method_exists($invoice, 'getFormattedInvoiceNumber')) {
            return $invoice->getFormattedInvoiceNumber();
        }

        return (string) ($invoice->invoiceNumber ?? $invoice->invoiceID);
    }

    /**
     * Safely format money values.
     */
    private function money($amount): string
    {
        return 'RM ' . number_format((float) ($amount ?? 0), 2);
    }

    /**
     * Main reusable professional email template for review and approval notifications.
     */
    private function buildProfessionalEmail(
        string $greetingName,
        string $mainMessage,
        array $details = [],
        ?string $nextStep = null
    ): string {
        $email = "Dear {$greetingName},\n\n";
        $email .= $mainMessage . "\n\n";

        if (! empty($details)) {
            $email .= "Details:\n";
            foreach ($details as $label => $value) {
                if ($value !== null && $value !== '') {
                    $email .= "- {$label}: {$value}\n";
                }
            }
            $email .= "\n";
        }

        if ($nextStep) {
            $email .= $nextStep . "\n\n";
        }

        $email .= "Thank you.\n\n";
        $email .= "Regards,\n";
        $email .= "KTM eDOIS System\n";
        $email .= "Kereta Api Tanah Melayu Berhad";

        return $email;
    }

    /**
     * Email sent to the officer when Admin assigns a Delivery Order review task.
     */
    private function buildDoAssignmentEmail(DeliveryOrder $deliveryOrder, User $officer): array
    {
        $subject = 'New Delivery Order Review Assignment - ' . $deliveryOrder->DONumber;

        $message = $this->buildProfessionalEmail(
            $this->userDisplayName($officer),
            'You have been assigned to review a Delivery Order through the KTM eDOIS platform.',
            [
                'Delivery Order Number' => $deliveryOrder->DONumber,
                'Purchase Order Number' => $deliveryOrder->PONumber ?? 'N/A',
                'Supplier' => $this->supplierDisplayName($deliveryOrder->supplier),
                'Current Status' => $deliveryOrder->status,
            ],
            'Please log in to the system and review the submitted Delivery Order and supporting documents before approving or rejecting the submission.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to supplier when Delivery Order is under review.
     */
    private function buildDoUnderReviewEmail(DeliveryOrder $deliveryOrder, ?User $reviewer = null): array
    {
        $subject = 'Delivery Order ' . $deliveryOrder->DONumber . ' Under Review';

        $reviewerName = $reviewer
            ? $this->userDisplayName($reviewer)
            : $this->userDisplayName($deliveryOrder->user);

        $message = $this->buildProfessionalEmail(
            $this->supplierDisplayName($deliveryOrder->supplier),
            'Your Delivery Order has been received and is currently under review by KTMB.',
            [
                'Delivery Order Number' => $deliveryOrder->DONumber,
                'Purchase Order Number' => $deliveryOrder->PONumber ?? 'N/A',
                'Review Status' => 'Under Review',
                'Assigned Reviewer' => $reviewerName,
            ],
            'The assigned reviewer will verify the submitted documents and update the review status accordingly. You will receive another notification once the review process has been completed.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to supplier when Delivery Order is approved.
     */
    private function buildDoApprovedEmail(DeliveryOrder $deliveryOrder, ?User $reviewer = null): array
    {
        $subject = 'Delivery Order ' . $deliveryOrder->DONumber . ' Approved';

        $message = $this->buildProfessionalEmail(
            $this->supplierDisplayName($deliveryOrder->supplier),
            'Your Delivery Order has been reviewed and approved by KTMB.',
            [
                'Delivery Order Number' => $deliveryOrder->DONumber,
                'Purchase Order Number' => $deliveryOrder->PONumber ?? 'N/A',
                'Review Status' => 'Approved',
                'Reviewed By' => $this->userDisplayName($reviewer ?? $deliveryOrder->user),
            ],
            'You may now proceed with the next related process according to the review and approval workflow.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to supplier when Delivery Order is rejected.
     */
    private function buildDoRejectedEmail(DeliveryOrder $deliveryOrder, string $reason, ?User $reviewer = null): array
    {
        $subject = 'Delivery Order ' . $deliveryOrder->DONumber . ' Rejected';

        $message = $this->buildProfessionalEmail(
            $this->supplierDisplayName($deliveryOrder->supplier),
            'Your Delivery Order has been reviewed and rejected by KTMB.',
            [
                'Delivery Order Number' => $deliveryOrder->DONumber,
                'Purchase Order Number' => $deliveryOrder->PONumber ?? 'N/A',
                'Review Status' => 'Rejected',
                'Rejection Reason' => $reason,
                'Reviewed By' => $this->userDisplayName($reviewer ?? $deliveryOrder->user),
            ],
            'Please review the rejection reason and make the required correction before resubmitting the document.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to supplier when invoice is forwarded to Finance.
     */
    private function buildInvoiceForwardedSupplierEmail(Invoice $invoice, DeliveryOrder $deliveryOrder): array
    {
        $invoiceNumber = $this->invoiceNumber($invoice);
        $subject = 'Invoice ' . $invoiceNumber . ' Forwarded to Finance';

        $message = $this->buildProfessionalEmail(
            $this->supplierDisplayName($deliveryOrder->supplier),
            'Your invoice has been forwarded to the Finance Department for further review.',
            [
                'Invoice Number' => $invoiceNumber,
                'Delivery Order Number' => $deliveryOrder->DONumber ?? 'N/A',
                'Invoice Total' => $this->money($invoice->total),
                'Current Status' => 'Finance Review',
            ],
            'The Finance Department will verify the invoice details, supporting documents, and payment claim information. You will receive another notification once the finance review has been completed.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to finance users when an invoice is waiting for review.
     */
    private function buildInvoiceFinanceTaskEmail(Invoice $invoice, DeliveryOrder $deliveryOrder, User $financeUser): array
    {
        $invoiceNumber = $this->invoiceNumber($invoice);
        $subject = 'Invoice Waiting for Finance Review - ' . $invoiceNumber;

        $message = $this->buildProfessionalEmail(
            $this->userDisplayName($financeUser),
            'An invoice has been forwarded to the Finance Department and requires your review through the KTM eDOIS platform.',
            [
                'Invoice Number' => $invoiceNumber,
                'Delivery Order Number' => $deliveryOrder->DONumber ?? 'N/A',
                'Supplier' => $this->supplierDisplayName($deliveryOrder->supplier),
                'Invoice Total' => $this->money($invoice->total),
                'Current Status' => 'Finance Review',
            ],
            'Please log in to the system and verify the invoice details before approving or rejecting the payment claim.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to supplier when Finance approves invoice.
     */
    private function buildInvoiceApprovedEmail(Invoice $invoice): array
    {
        $invoiceNumber = $this->invoiceNumber($invoice);
        $subject = 'Invoice ' . $invoiceNumber . ' Approved for Payment Processing';

        $message = $this->buildProfessionalEmail(
            $this->supplierDisplayName($invoice->supplier),
            'Your invoice has been reviewed and approved by the Finance Department.',
            [
                'Invoice Number' => $invoiceNumber,
                'Delivery Order Number' => optional($invoice->deliveryOrder)->DONumber ?? 'N/A',
                'Invoice Total' => $this->money($invoice->total),
                'Current Status' => 'Payment Processing',
            ],
            'The invoice will proceed to the payment processing stage. You will be notified once the payment status has been updated.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to supplier when Finance rejects invoice.
     */
    private function buildInvoiceRejectedEmail(Invoice $invoice, string $reason): array
    {
        $invoiceNumber = $this->invoiceNumber($invoice);
        $subject = 'Invoice ' . $invoiceNumber . ' Rejected';

        $message = $this->buildProfessionalEmail(
            $this->supplierDisplayName($invoice->supplier),
            'Your invoice has been reviewed and rejected by the Finance Department.',
            [
                'Invoice Number' => $invoiceNumber,
                'Delivery Order Number' => optional($invoice->deliveryOrder)->DONumber ?? 'N/A',
                'Invoice Total' => $this->money($invoice->total),
                'Current Status' => 'Rejected',
                'Rejection Reason' => $reason,
            ],
            'Please review the rejection reason and make the required correction before resubmitting the invoice.'
        );

        return [$subject, $message];
    }

    /**
     * Email sent to supplier when invoice is marked as paid.
     */
    private function buildInvoicePaidEmail(Invoice $invoice): array
    {
        $invoiceNumber = $this->invoiceNumber($invoice);
        $subject = 'Invoice ' . $invoiceNumber . ' Payment Completed';

        $message = $this->buildProfessionalEmail(
            $this->supplierDisplayName($invoice->supplier),
            'Your invoice payment has been completed by KTMB.',
            [
                'Invoice Number' => $invoiceNumber,
                'Delivery Order Number' => optional($invoice->deliveryOrder)->DONumber ?? 'N/A',
                'Paid Amount' => $this->money($invoice->total),
                'Current Status' => 'Paid',
            ],
            'This notification is generated automatically by the KTM eDOIS platform for your reference.'
        );

        return [$subject, $message];
    }

    private function createAuditLog(string $action, string $description, string $affectedRecord): void
    {
        if (! Schema::hasTable('auditlog')) {
            return;
        }

        $user = $this->currentUser();

        $data = [
            'userID' => $user->userID,
            'action' => $action,
            'affectedRecord' => $affectedRecord,
            'timeStamp' => now(),
        ];

        $optionalColumns = [
            'username' => $user->username,
            'module' => 'Internal Review & Approval',
            'description' => $description,
            'status' => 'Success',
        ];

        foreach ($optionalColumns as $column => $value) {
            if (Schema::hasColumn('auditlog', $column)) {
                $data[$column] = $value;
            }
        }

        DB::table('auditlog')->insert($data);
    }
}
