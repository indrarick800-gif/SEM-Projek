<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Services\APIMiddleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DeliveryOrderController extends Controller
{
    public function __construct(
        private readonly APIMiddleware $apiMiddleware
    ) {}

    public function index(): View
    {
        $dashboardData = DeliveryOrder::dashboardForSupplier(
            $this->authenticatedSupplierID()
        );

        return view('Module_2.vendor_do_list', $dashboardData);
    }

    public function createDO(): View|RedirectResponse
    {
        $supplierID = $this->authenticatedSupplierID();
        $masterResult = $this->apiMiddleware->getVendorForSupplier($supplierID);

        if (! $masterResult['success']) {
            return redirect()
                ->route('vendor.profile')
                ->withErrors([
                    'access' => 'Unable to retrieve your vendor record from the KTM Vendor Master database.',
                ]);
        }

        if (! $masterResult['allows_access']) {
            return redirect()
                ->route('vendor.profile')
                ->withErrors([
                    'access' => 'Access restricted. Only active or verified vendors can submit Delivery Orders.',
                ]);
        }

        $supplier = $masterResult['data'];

        return view('Module_2.vendor_do_create', compact('supplier'));
    }

    public function storeDO(Request $request): RedirectResponse
    {
        $supplierID = $this->authenticatedSupplierID();

        $statusCheck = $this->apiMiddleware->checkVendorStatus($supplierID);

        if (! $statusCheck['success']) {
            return back()
                ->withErrors([
                    'supplier' => 'Unable to verify vendor status with the KTM Vendor Master database.',
                ])
                ->withInput();
        }

        if (! $statusCheck['allows_access']) {
            return back()
                ->withErrors([
                    'supplier' => 'Only active or verified vendors can save or submit Delivery Orders.',
                ])
                ->withInput();
        }

        $action = $request->input('action', 'submit');

        if (! $this->isValidAction($action)) {
            return back()
                ->withErrors(['action' => 'Invalid Delivery Order action.'])
                ->withInput();
        }

        $isDraft = $action === 'draft';

        $validated = $request->validate(
            DeliveryOrder::submissionRules($supplierID, $isDraft)
        );

        [$doLink, $proofLink] = $this->storeSubmissionFiles($request);

        $deliveryOrder = DeliveryOrder::createFromSubmission(
            $validated,
            $supplierID,
            $doLink,
            $proofLink,
            $isDraft
        );

        if (! $isDraft) {
            $this->createNotification(
                'Delivery Order '.$deliveryOrder->DONumber.' has been submitted.',
                $supplierID
            );
        }

        return redirect()
            ->route('module2.do-delivering.index')
            ->with(
                'success',
                $isDraft
                    ? 'Delivery Order saved as draft successfully.'
                    : 'Delivery Order submitted successfully.'
            );
    }

    public function show(int $id): View
    {
        $deliveryOrder = DeliveryOrder::findForSupplierOrFail(
            $id,
            $this->authenticatedSupplierID()
        );

        return view('Module_2.vendor_do_show', compact('deliveryOrder'));
    }

    public function edit(int $DOID): View|RedirectResponse
    {
        $supplierID = $this->authenticatedSupplierID();
        $masterResult = $this->apiMiddleware->getVendorForSupplier($supplierID);

        if (! $masterResult['success'] || ! $masterResult['allows_access']) {
            return redirect()
                ->route('vendor.profile')
                ->withErrors([
                    'access' => 'Only active or verified vendors can edit Delivery Order drafts.',
                ]);
        }

        $supplier = $masterResult['data'];

        $deliveryOrder = DeliveryOrder::findEditableDraftForSupplierOrFail(
            $DOID,
            $supplierID
        );

        return view('Module_2.vendor_do_edit', compact(
            'deliveryOrder',
            'supplier'
        ));
    }

    public function update(Request $request, int $DOID): RedirectResponse
    {
        $supplierID = $this->authenticatedSupplierID();

        $statusCheck = $this->apiMiddleware->checkVendorStatus($supplierID);

        if (! $statusCheck['success']) {
            return back()
                ->withErrors([
                    'supplier' => 'Unable to verify vendor status with the KTM Vendor Master database.',
                ])
                ->withInput();
        }

        if (! $statusCheck['allows_access']) {
            return back()
                ->withErrors([
                    'supplier' => 'Only active or verified vendors can update Delivery Order drafts.',
                ])
                ->withInput();
        }

        $deliveryOrder = DeliveryOrder::findEditableDraftForSupplierOrFail(
            $DOID,
            $supplierID
        );

        $action = $request->input('action');

        if (! $this->isValidAction($action)) {
            return back()
                ->withErrors(['action' => 'Invalid Delivery Order action.'])
                ->withInput();
        }

        $isDraft = $action === 'draft';

        $validated = $request->validate(
            DeliveryOrder::submissionRules($supplierID, $isDraft, $deliveryOrder)
        );

        [$doLink, $proofLink] = $this->storeSubmissionFiles($request, $deliveryOrder);

        $deliveryOrder->updateFromSubmission(
            $validated,
            $doLink,
            $proofLink,
            $isDraft
        );

        if (! $isDraft) {
            $this->createNotification(
                'Delivery Order '.$deliveryOrder->DONumber.' has been submitted.',
                $supplierID
            );
        }

        return redirect()
            ->route('module2.do-delivering.index')
            ->with(
                'success',
                $isDraft
                    ? 'Delivery Order draft updated successfully.'
                    : 'Delivery Order submitted successfully.'
            );
    }

    public function openDocument(int $id)
    {
        $deliveryOrder = DeliveryOrder::findForSupplierOrFail(
            $id,
            $this->authenticatedSupplierID()
        );

        return $this->streamStoredFile($deliveryOrder->DOLink, 'Delivery Order document');
    }

    public function openProof(int $id)
    {
        $deliveryOrder = DeliveryOrder::findForSupplierOrFail(
            $id,
            $this->authenticatedSupplierID()
        );

        return $this->streamStoredFile($deliveryOrder->proofLink, 'Proof of Delivery');
    }

    private function storeSubmissionFiles(Request $request, ?DeliveryOrder $deliveryOrder = null): array
    {
        $doLink = $deliveryOrder?->DOLink ?? '';
        $proofLink = $deliveryOrder?->proofLink;

        if ($request->hasFile('DO_file')) {
            $doPath = $request->file('DO_file')
                ->store('module2/do_documents', 'public');
            $doLink = 'storage/'.$doPath;
        }

        if ($request->hasFile('Proof_file')) {
            $proofPath = $request->file('Proof_file')
                ->store('module2/proof_documents', 'public');
            $proofLink = 'storage/'.$proofPath;
        }

        return [$doLink, $proofLink];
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

    private function authenticatedSupplierID(): int
    {
        return (int) Auth::guard('vendor')->id();
    }

    private function isValidAction(?string $action): bool
    {
        return in_array($action, ['draft', 'submit'], true);
    }

    private function createNotification(string $content, int $supplierID): void
    {
        if (! Schema::hasTable('notification')) {
            return;
        }

        DB::table('notification')->insert([
            'supplierID' => $supplierID,
            'userID' => null,
            'type' => 'Delivery Order',
            'content' => $content,
            'status' => 'Unread',
            'createdAt' => now(),
        ]);
    }
}
