<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'KTM eDOIS' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/vendor_delivery_order.css'])
    @if(request()->routeIs('module3.invoice.*'))
        <link rel="stylesheet" href="{{ asset('invoice.css') }}">
    @endif
    @stack('styles')
</head>
<body>
@php
    $isVendor = auth('vendor')->check();
    $isOfficer = auth('web')->check();
    $vendorUser = $isVendor ? auth('vendor')->user() : null;
    $vendorCanSubmit = $vendorUser
        ? \App\Services\APIMiddleware::allowsAccess($vendorUser->supplierCtcStatus ?? '')
        : false;
@endphp

<div class="vendor-app">
    <div class="vendor-topbar">
        <div class="vendor-system-title">KTM eDOIS System</div>

        <div class="vendor-user-area">
            @if($isVendor)
                <a href="{{ route('vendor.profile') }}" class="vendor-avatar" title="View Vendor Profile">
                    <i class="bi bi-person-circle"></i>
                </a>
            @else
                <div class="vendor-avatar">
                    <i class="bi bi-person-circle"></i>
                </div>
            @endif

            <div class="vendor-welcome">
                @if($isVendor)
                    Welcome, {{ optional($vendorUser)->supplierCompName ?? 'Vendor' }} (Vendor)
                @elseif($isOfficer)
                    Welcome, {{ auth('web')->user()->name }}
                    @if(auth('web')->user()->role)
                        ({{ auth('web')->user()->role }})
                    @endif
                @else
                    Welcome, Guest
                @endif
            </div>

            @if($isVendor || $isOfficer)
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="vendor-logout border-0 bg-transparent" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <nav class="navbar navbar-expand-lg vendor-navbar">
        <div class="container-fluid px-5">
            @if($isOfficer)
                <a class="navbar-brand vendor-brand" href="{{ route('officer.vendor-registry') }}">
                    <div class="vendor-logo-box">KTMB</div>
                    <div>
                        <div class="vendor-panel-title">KTMB OFFICER</div>
                        <small class="vendor-panel-subtitle">Vendor Registry and API Monitoring</small>
                    </div>
                </a>
            @else
                <a class="navbar-brand vendor-brand" href="{{ route('module2.do-delivering.index') }}">
                    <div class="vendor-logo-box">KTMB</div>
                    <div>
                        <div class="vendor-panel-title">VENDOR</div>
                        <small class="vendor-panel-subtitle">Delivery Order & Invoice Submission Panel</small>
                    </div>
                </a>
            @endif

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNav">
                <ul class="navbar-nav align-items-lg-center">
                    @if($isVendor)
                        <li class="nav-item">
                            @if($vendorCanSubmit)
                                <a class="nav-link {{ request()->routeIs('module2.do-delivering.index') ? 'active' : '' }}"
                                   href="{{ route('module2.do-delivering.index') }}">
                                    Home
                                </a>
                            @else
                                <span class="nav-link text-muted" title="Access restricted. Vendor is inactive.">Home</span>
                            @endif
                        </li>

                        <li class="nav-item dropdown">
                            @if($vendorCanSubmit)
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('module2.do-delivering.*') ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown">
                                    Delivery Order
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('module2.do-delivering.index') }}">
                                            DO Status
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('module2.do-delivering.do.create') }}">
                                            Submit DO
                                        </a>
                                    </li>
                                </ul>
                            @else
                                <span class="nav-link text-muted" title="Access restricted. Vendor is inactive.">
                                    Delivery Order
                                </span>
                            @endif
                        </li>


                        <li class="nav-item dropdown">
                            @if($vendorCanSubmit)
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('module3.invoice.*') ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown">
                                    Invoice
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('module3.invoice.index') }}">
                                            Invoice Status
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('module3.invoice.create') }}">
                                            Create Invoice
                                        </a>
                                    </li>
                                </ul>
                            @else
                                <span class="nav-link text-muted" title="Access restricted. Vendor is inactive.">
                                    Invoice
                                </span>
                            @endif
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('vendor.profile') ? 'active' : '' }}"
                               href="{{ route('vendor.profile') }}">
                                Profile
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('vendor.notifications*') ? 'active' : '' }}"
                               href="{{ route('vendor.notifications') }}">
                                Notifications
                            </a>
                        </li>
                    @elseif($isOfficer)
                        @php
                            $internalRole = strtolower((string) (auth('web')->user()->role ?? ''));

                            $module4Route = match ($internalRole) {
                                'admin' => 'module4.admin.dashboard',
                                'finance' => 'module4.finance.invoices',
                                default => 'module4.officer.tasks',
                            };

                            $module4Label = match ($internalRole) {
                                'admin' => 'Review & Approval',
                                'finance' => 'Finance Review',
                                default => 'My Review Tasks',
                            };
                        @endphp

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('officer.vendor-registry*') ? 'active' : '' }}"
                               href="{{ route('officer.vendor-registry') }}">
                                Vendor Registry
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('module4.*') ? 'active' : '' }}"
                               href="{{ route($module4Route) }}">
                                <i class="bi bi-clipboard-check me-1"></i>{{ $module4Label }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main class="vendor-main">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->has('access'))
            <div class="alert alert-warning alert-dismissible fade show">
                {{ $errors->first('access') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any() && ! $errors->has('access'))
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
