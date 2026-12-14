<?php

namespace App\Http\Controllers;

use App\Services\APIMiddleware;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorRegistryController extends Controller
{
    public function __construct(
        private readonly APIMiddleware $apiMiddleware
    ) {}

    public function index(Request $request): View
    {
        $result = $this->apiMiddleware->getVendorList();
        $searchKeyword = trim((string) $request->input('searchKeyword', ''));

        if (! $result['success']) {
            return view('Module_1.VendorRegistryList', [
                'unauthorized' => false,
                'vendors' => collect(),
                'searchKeyword' => $searchKeyword,
                'noRecords' => true,
                'apiError' => true,
            ]);
        }

        $vendors = $result['data'];

        if ($searchKeyword !== '') {
            $vendors = $this->searchVendors($vendors, $searchKeyword);
        }

        return view('Module_1.VendorRegistryList', [
            'unauthorized' => false,
            'vendors' => $vendors,
            'searchKeyword' => $searchKeyword,
            'noRecords' => $vendors->isEmpty(),
            'apiError' => false,
        ]);
    }

    public function show(int $supplierID): View
    {
        $result = $this->apiMiddleware->getVendorById($supplierID);

        if (! $result['success'] || ! $result['data']) {
            return view('Module_1.VendorRegistryDetails', [
                'notFound' => true,
                'vendor' => null,
                'isActive' => false,
                'isVerified' => false,
                'isInactive' => false,
            ]);
        }

        $vendor = $result['data'];
        $status = $vendor->supplierCtcStatus;

        return view('Module_1.VendorRegistryDetails', [
            'notFound' => false,
            'vendor' => $vendor,
            'isActive' => APIMiddleware::isActive($status),
            'isVerified' => APIMiddleware::isVerified($status),
            'isInactive' => APIMiddleware::isInactive($status),
        ]);
    }

    private function searchVendors($vendors, string $searchKeyword)
    {
        $keyword = mb_strtolower($searchKeyword);

        return $vendors->filter(function ($vendor) use ($keyword) {
            return str_contains(mb_strtolower((string) $vendor->supplierID), $keyword)
                || str_contains(mb_strtolower((string) ($vendor->supplierCompName ?? '')), $keyword)
                || str_contains(mb_strtolower((string) ($vendor->supplierCompRegNo ?? '')), $keyword);
        })->values();
    }
}
