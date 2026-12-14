<?php

namespace App\Http\Middleware;

use App\Services\APIMiddleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveVendor
{
    public function __construct(
        private readonly APIMiddleware $apiMiddleware
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('vendor')->check()) {
            $supplierID = (int) Auth::guard('vendor')->id();
            $statusCheck = $this->apiMiddleware->checkVendorStatus($supplierID);

            if (! $statusCheck['success'] || ! $statusCheck['allows_access']) {
                return redirect()
                    ->route('vendor.profile')
                    ->withErrors(['access' => 'Access restricted. Vendor is inactive.']);
            }
        }

        return $next($request);
    }
}
