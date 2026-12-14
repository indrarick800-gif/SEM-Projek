<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\User;
use App\Services\APIMiddleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly APIMiddleware $apiMiddleware
    ) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('vendor')->check()) {
            return redirect()->route('module2.do-delivering.index');
        }

        if (Auth::guard('web')->check()) {
            return redirect()->route('officer.vendor-registry');
        }

        return view('Module_1.login');
    }

    public function handleLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:Vendor,KTMB Officer'],
        ]);

        if ($credentials['role'] === 'Vendor') {
            return $this->authenticateVendor(
                trim($credentials['username']),
                $credentials['password'],
                $request
            );
        }

        return $this->authenticateOfficer(
            trim($credentials['username']),
            $credentials['password'],
            $request
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        Auth::guard('vendor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function authenticateVendor(
        string $username,
        string $password,
        Request $request
    ): RedirectResponse {
        $supplier = Supplier::where('username', $username)->first();

        if (! $supplier || ! $this->verifyPassword($password, (string) $supplier->password)) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['login' => 'Invalid username or password.']);
        }

        $statusCheck = $this->apiMiddleware->checkVendorStatus((int) $supplier->supplierID);

        if (! $statusCheck['success']) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['login' => 'Unable to verify vendor status. Please try again later.']);
        }

        if (! $statusCheck['allows_access']) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['login' => 'Access denied. The vendor account is inactive.']);
        }

        $this->upgradePlainTextPassword($supplier, $password);

        Auth::guard('vendor')->login($supplier);
        $request->session()->regenerate();
        $request->session()->put('account_type', 'vendor');

        return redirect()->intended(route('module2.do-delivering.index'));
    }

    private function authenticateOfficer(
        string $username,
        string $password,
        Request $request
    ): RedirectResponse {
        $user = User::where('username', $username)->first();

        if (! $user || ! $this->verifyPassword($password, (string) $user->password)) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['login' => 'Invalid username or password.']);
        }

        if (strcasecmp((string) $user->status, 'Active') !== 0) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['login' => 'Access denied. The KTMB account is inactive.']);
        }

        $this->upgradePlainTextPassword($user, $password);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->put([
            'account_type' => 'officer',
            'internal_role' => $user->role,
        ]);

        $user->lastLogin = now();
        $user->save();

        return redirect()->intended(route('officer.vendor-registry'));
    }

    private function verifyPassword(string $plain, string $stored): bool
    {
        if ($stored === '') {
            return false;
        }

        if (! $this->looksHashed($stored)) {
            return hash_equals($stored, $plain);
        }

        return Hash::check($plain, $stored);
    }

    private function upgradePlainTextPassword(User|Supplier $account, string $plain): void
    {
        $stored = (string) $account->password;

        if (! $this->looksHashed($stored)) {
            $account->password = Hash::make($plain);
            $account->save();
        }
    }

    private function looksHashed(string $value): bool
    {
        return str_starts_with($value, '$2y$')
            || str_starts_with($value, '$2a$')
            || str_starts_with($value, '$2b$')
            || str_starts_with($value, '$argon2i$')
            || str_starts_with($value, '$argon2id$');
    }
}
