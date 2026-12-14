<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeliveryOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VendorProfileController;
use App\Http\Controllers\VendorRegistryController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware(['guest:web', 'guest:vendor'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'handleLogin'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware(['auth:web,vendor'])
    ->name('logout');

Route::middleware(['auth:vendor'])->group(function () {
    Route::get('/vendor/profile', [VendorProfileController::class, 'index'])
        ->name('vendor.profile');

    Route::get('/vendor/notifications', [NotificationController::class, 'index'])
        ->name('vendor.notifications');

    Route::get('/vendor/notifications/{notificationID}', [NotificationController::class, 'show'])
        ->whereNumber('notificationID')
        ->name('vendor.notifications.show');

    Route::prefix('module2/do-delivering')
        ->middleware('vendor.active')
        ->name('module2.do-delivering.')
        ->group(function () {

            Route::get(
                '/',
                [DeliveryOrderController::class, 'index']
            )->name('index');

            Route::get(
                '/do/create',
                [DeliveryOrderController::class, 'createDO']
            )->name('do.create');

            Route::post(
                '/do/store',
                [DeliveryOrderController::class, 'storeDO']
            )->name('do.store');

            Route::get(
                '/do/{DOID}/edit',
                [DeliveryOrderController::class, 'edit']
            )
                ->whereNumber('DOID')
                ->name('do.edit');

            Route::put(
                '/do/{DOID}',
                [DeliveryOrderController::class, 'update']
            )
                ->whereNumber('DOID')
                ->name('do.update');

            Route::get(
                '/{id}/document',
                [DeliveryOrderController::class, 'openDocument']
            )
                ->whereNumber('id')
                ->name('document');

            Route::get(
                '/{id}/proof',
                [DeliveryOrderController::class, 'openProof']
            )
                ->whereNumber('id')
                ->name('proof');

            Route::get(
                '/{id}/show',
                [DeliveryOrderController::class, 'show']
            )
                ->whereNumber('id')
                ->name('show');
        });

    Route::prefix('module3/invoices')
        ->middleware('vendor.active')
        ->name('module3.invoice.')
        ->group(function () {
            Route::get('/', [InvoiceController::class, 'index'])->name('index');
            Route::get('/create', [InvoiceController::class, 'create'])->name('create');
            Route::post('/', [InvoiceController::class, 'store'])->name('store');
            Route::get('/export/csv', [InvoiceController::class, 'exportCsv'])->name('export');
            Route::get('/{id}', [InvoiceController::class, 'show'])->whereNumber('id')->name('show');
            Route::get('/{id}/edit', [InvoiceController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [InvoiceController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('/{id}', [InvoiceController::class, 'destroy'])->whereNumber('id')->name('destroy');
            Route::get('/{id}/preview', [InvoiceController::class, 'previewPdf'])->whereNumber('id')->name('preview');
        });
});

Route::middleware(['auth:web'])->group(function () {
    Route::get('/officer/vendor-registry', [VendorRegistryController::class, 'index'])
        ->name('officer.vendor-registry');

    Route::get('/officer/vendor-registry/{supplierID}', [VendorRegistryController::class, 'show'])
        ->whereNumber('supplierID')
        ->name('officer.vendor-registry.show');
});




Route::middleware(['auth:web'])
    ->prefix('module4')
    ->name('module4.')
    ->group(function () {
        Route::get('/', [ReviewController::class, 'moduleHome'])->name('home');

        Route::get('/admin/dashboard', [ReviewController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::post('/admin/do/{id}/assign', [ReviewController::class, 'assignOfficer'])
            ->whereNumber('id')
            ->name('admin.assign');

        Route::get('/officer/tasks', [ReviewController::class, 'officerTasks'])->name('officer.tasks');
        Route::get('/do/{id}/document', [ReviewController::class, 'openDODocument'])
            ->whereNumber('id')
            ->name('do.document');
        Route::get('/do/{id}/proof', [ReviewController::class, 'openDOProof'])
            ->whereNumber('id')
            ->name('do.proof');
        Route::get('/do/{id}/review', [ReviewController::class, 'reviewDO'])
            ->whereNumber('id')
            ->name('do.review');
        Route::post('/do/{id}/under-review', [ReviewController::class, 'pendingDO'])
            ->whereNumber('id')
            ->name('do.pending');
        Route::post('/do/{id}/approve', [ReviewController::class, 'approveDO'])
            ->whereNumber('id')
            ->name('do.approve');
        Route::post('/do/{id}/reject', [ReviewController::class, 'rejectDO'])
            ->whereNumber('id')
            ->name('do.reject');
        Route::post('/do/{id}/forward-finance', [ReviewController::class, 'forwardToFinance'])
            ->whereNumber('id')
            ->name('do.forward-finance');

        Route::get('/finance/invoices', [ReviewController::class, 'financeInvoiceList'])->name('finance.invoices');
        Route::get('/finance/invoices/{id}/proof', function ($id) {
            $invoice = \App\Models\Invoice::with('deliveryOrder')->findOrFail($id);

            // In this system, Proof of Delivery belongs to the related Delivery Order.
            // The old invoice.proofofDelivery column is kept only as a fallback for older invoice uploads.
            $deliveryOrder = $invoice->deliveryOrder;
            $storedPath = $deliveryOrder && !empty($deliveryOrder->proofLink)
                ? $deliveryOrder->proofLink
                : $invoice->proofofDelivery;

            $sourceLabel = $deliveryOrder && !empty($deliveryOrder->proofLink)
                ? 'Delivery Order proofLink'
                : 'Invoice proofofDelivery fallback';

            $storedPath = trim((string) $storedPath);

            if ($storedPath === '') {
                return response(
                    'Proof of Delivery has not been uploaded for the related Delivery Order.',
                    404
                );
            }

            // Normalise path saved by Module 2 / Module 3.
            // Examples:
            // storage/module2/proof_documents/file.pdf
            // storage/module3/invoice_proofs/file.pdf
            // module2/proof_documents/file.pdf
            $normalisedPath = str_replace('\\', '/', urldecode($storedPath));
            $normalisedPath = ltrim($normalisedPath, '/');

            if (str_contains($normalisedPath, '..')) {
                abort(403, 'Invalid proof file path.');
            }

            $pathWithoutPublicPrefix = preg_replace('#^(storage/|public/)#', '', $normalisedPath);

            $candidatePaths = array_unique([
                public_path($normalisedPath),
                public_path('storage/' . $pathWithoutPublicPrefix),
                storage_path('app/public/' . $pathWithoutPublicPrefix),
                storage_path('app/' . $pathWithoutPublicPrefix),
            ]);

            foreach ($candidatePaths as $candidatePath) {
                if (is_file($candidatePath)) {
                    return response()->file($candidatePath);
                }
            }

            return response(
                'Proof of Delivery file was not found on the server. Source: ' . $sourceLabel .
                '. Saved database path: ' . $storedPath .
                '. Please check that the Delivery Order proof file exists in storage/app/public/' .
                $pathWithoutPublicPrefix . ' and run php artisan storage:link.',
                404
            );
        })
            ->whereNumber('id')
            ->name('finance.invoice.proof');

        Route::get('/finance/invoices/{id}', [ReviewController::class, 'financeInvoiceShow'])
            ->whereNumber('id')
            ->name('finance.invoice.show');
        Route::post('/finance/invoices/{id}/approve', [ReviewController::class, 'financeApprove'])
            ->whereNumber('id')
            ->name('finance.invoice.approve');
        Route::post('/finance/invoices/{id}/reject', [ReviewController::class, 'financeReject'])
            ->whereNumber('id')
            ->name('finance.invoice.reject');
        Route::post('/finance/invoices/{id}/paid', [ReviewController::class, 'financeMarkPaid'])
            ->whereNumber('id')
            ->name('finance.invoice.paid');

        Route::get('/notifications', [ReviewController::class, 'notifications'])->name('notifications');
        Route::get('/audit-log', [ReviewController::class, 'showAuditLog'])->name('audit-log');
        Route::get('/audit-log/download', [ReviewController::class, 'downloadAuditCsv'])->name('audit-log.download');
    });

