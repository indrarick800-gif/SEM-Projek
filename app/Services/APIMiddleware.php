<?php

namespace App\Services;

use App\Models\ApiLog;
use App\Models\Supplier;
use App\Models\VendorMaster;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class APIMiddleware
{
    /**
     * Retrieve all registered vendors from the separate KTM Vendor Master database.
     *
     * @return array{success: bool, data: Collection, error?: string}
     */
    public function getVendorList(): array
    {
        try {
            $vendors = VendorMaster::query()
                ->select(
                    'supplierID',
                    'companyName',
                    'supplierName',
                    'vendorNumber',
                    'status',
                    'contactPerson',
                    'phoneNum',
                    'email',
                    'billingAddress',
                    'inactiveDate'
                )
                ->orderBy('companyName')
                ->get();

            $this->logApiCall(
                'GET_VENDOR_LIST',
                null,
                'Success',
                null,
                'Retrieved '.$vendors->count().' vendor record(s) from the separate KTM Vendor Master database.'
            );

            return [
                'success' => true,
                'data' => $vendors,
            ];
        } catch (Throwable $e) {
            $this->logApiCall(
                'GET_VENDOR_LIST',
                null,
                'Failed',
                $e->getMessage(),
                'Unable to connect to or query the KTM Vendor Master database.'
            );

            return [
                'success' => false,
                'data' => collect(),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Retrieve a vendor directly by the master database supplier ID.
     * Used by the KTMB officer vendor registry.
     *
     * @return array{success: bool, data: ?VendorMaster, status?: ?string, error?: string}
     */
    public function getVendorById(int $supplierID): array
    {
        try {
            $vendor = VendorMaster::where('supplierID', $supplierID)->first();

            if (! $vendor) {
                $this->logApiCall(
                    'GET_VENDOR_DETAILS',
                    $supplierID,
                    'Failed',
                    'Vendor record was not found in the KTM Vendor Master database.',
                    null
                );

                return [
                    'success' => false,
                    'data' => null,
                    'error' => 'Vendor record not found.',
                ];
            }

            $this->logApiCall(
                'GET_VENDOR_DETAILS',
                $supplierID,
                'Success',
                null,
                'Vendor details retrieved from the KTM Vendor Master database. Status: '.$vendor->status.'.'
            );

            return [
                'success' => true,
                'data' => $vendor,
                'status' => $vendor->status,
            ];
        } catch (Throwable $e) {
            $this->logApiCall(
                'GET_VENDOR_DETAILS',
                $supplierID,
                'Failed',
                $e->getMessage(),
                null
            );

            return [
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Retrieve the master vendor record that belongs to a local eDOIS supplier account.
     * The stable link between both databases is vendorNumber.
     *
     * @return array{success: bool, data: ?VendorMaster, status: ?string, allows_access: bool, error?: string}
     */
    public function getVendorForSupplier(int $supplierID): array
    {
        try {
            $resolved = $this->resolveMasterVendor($supplierID);

            if (! $resolved['success']) {
                $this->logApiCall(
                    'GET_VENDOR_DETAILS',
                    $supplierID,
                    'Failed',
                    $resolved['error'],
                    null
                );

                return [
                    'success' => false,
                    'data' => null,
                    'status' => null,
                    'allows_access' => false,
                    'error' => $resolved['error'],
                ];
            }

            /** @var VendorMaster $vendor */
            $vendor = $resolved['vendor'];
            $status = $vendor->status;

            $this->logApiCall(
                'GET_VENDOR_DETAILS',
                $supplierID,
                'Success',
                null,
                'Vendor '.$vendor->vendorNumber.' was matched to the local eDOIS supplier account. Status: '.$status.'.'
            );

            return [
                'success' => true,
                'data' => $vendor,
                'status' => $status,
                'allows_access' => self::allowsAccess($status),
            ];
        } catch (Throwable $e) {
            $this->logApiCall(
                'GET_VENDOR_DETAILS',
                $supplierID,
                'Failed',
                $e->getMessage(),
                null
            );

            return [
                'success' => false,
                'data' => null,
                'status' => null,
                'allows_access' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Confirm vendor status using the separate KTM Vendor Master database.
     *
     * @return array{success: bool, status: ?string, allows_access: bool, data: ?VendorMaster, error?: string}
     */
    public function checkVendorStatus(int $supplierID): array
    {
        try {
            $resolved = $this->resolveMasterVendor($supplierID);

            if (! $resolved['success']) {
                $this->logApiCall(
                    'CHECK_VENDOR_STATUS',
                    $supplierID,
                    'Failed',
                    $resolved['error'],
                    null
                );

                return [
                    'success' => false,
                    'status' => null,
                    'allows_access' => false,
                    'data' => null,
                    'error' => $resolved['error'],
                ];
            }

            /** @var VendorMaster $vendor */
            $vendor = $resolved['vendor'];
            $status = $vendor->status;

            $this->logApiCall(
                'CHECK_VENDOR_STATUS',
                $supplierID,
                'Success',
                null,
                'Vendor '.$vendor->vendorNumber.' status confirmed as '.$status.' using the separate KTM Vendor Master database.'
            );

            return [
                'success' => true,
                'status' => $status,
                'allows_access' => self::allowsAccess($status),
                'data' => $vendor,
            ];
        } catch (Throwable $e) {
            $this->logApiCall(
                'CHECK_VENDOR_STATUS',
                $supplierID,
                'Failed',
                $e->getMessage(),
                null
            );

            return [
                'success' => false,
                'status' => null,
                'allows_access' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    public static function allowsAccess(?string $status): bool
    {
        $normalized = strtolower(trim((string) $status));

        return in_array($normalized, ['active', 'verified'], true);
    }

    public static function isInactive(?string $status): bool
    {
        return strcasecmp((string) $status, 'Inactive') === 0;
    }

    public static function isVerified(?string $status): bool
    {
        return strcasecmp((string) $status, 'Verified') === 0;
    }

    public static function isActive(?string $status): bool
    {
        return strcasecmp((string) $status, 'Active') === 0;
    }

    /**
     * @return array{success: bool, vendor?: VendorMaster, error?: string}
     */
    private function resolveMasterVendor(int $supplierID): array
    {
        $localSupplier = Supplier::where('supplierID', $supplierID)->first();

        if (! $localSupplier) {
            return [
                'success' => false,
                'error' => 'Local eDOIS supplier account was not found.',
            ];
        }

        $vendorNumber = trim((string) $localSupplier->vendorNumber);

        if ($vendorNumber === '') {
            return [
                'success' => false,
                'error' => 'The local supplier account does not contain a vendor number.',
            ];
        }

        $vendor = VendorMaster::where('vendorNumber', $vendorNumber)->first();

        if (! $vendor) {
            return [
                'success' => false,
                'error' => 'No matching vendor record was found in the KTM Vendor Master database for vendor number '.$vendorNumber.'.',
            ];
        }

        return [
            'success' => true,
            'vendor' => $vendor,
        ];
    }

    private function logApiCall(
        string $apiAction,
        ?int $supplierID,
        string $apiStatus,
        ?string $errorMessage,
        ?string $apiDetails
    ): void {
        try {
            if (! Schema::hasTable('apilog')) {
                return;
            }

            ApiLog::create([
                'supplierID' => $supplierID,
                'apiAction' => $apiAction,
                'apiStatus' => $apiStatus,
                'errorMessage' => $errorMessage,
                'apiDetails' => $apiDetails,
                'timestamp' => now(),
            ]);
        } catch (Throwable) {
            // API logging must not stop login or submission operations.
        }
    }
}
