<?php

namespace App\Http\Controllers;

use App\Services\APIMiddleware;
use Illuminate\Support\Facades\Auth;

class VendorProfileController extends Controller
{
    public function __construct(
        private readonly APIMiddleware $apiMiddleware
    ) {}

    public function index()
    {
        if (! Auth::guard('vendor')->check()) {
            return redirect()->route('login');
        }

        $supplierID = (int) Auth::guard('vendor')->id();

        $result = $this->apiMiddleware->getVendorForSupplier($supplierID);

        if (! $result['success'] || ! $result['data']) {
            return view('Module_1.VendorProfile', [
                'notFound' => true,
                'supplier' => null,
                'isActive' => false,
                'isVerified' => false,
                'isInactive' => false,
            ]);
        }

        $supplier = $result['data'];
        $status = $supplier->supplierCtcStatus;

        return view('Module_1.VendorProfile', [
            'notFound' => false,
            'supplier' => $supplier,
            'isActive' => APIMiddleware::isActive($status),
            'isVerified' => APIMiddleware::isVerified($status),
            'isInactive' => APIMiddleware::isInactive($status),
        ]);
    }
}
