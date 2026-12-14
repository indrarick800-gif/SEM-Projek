@extends('layouts.vendor_delivery_order_layout', ['title' => 'Vendor Registry List'])

@section('content')

<h1 class="m2-page-title">Vendor Registry List</h1>
<p class="m2-subtitle">KTMB Officer view of vendors from KTM Vendor Master Database via APIMiddleware.</p>

@if($unauthorized ?? false)
    <div class="alert alert-danger" role="alert">Unauthorized access.</div>
@else
    @if($errors->has('access'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('access') }}</div>
    @endif

    @if($errors->has('vendor'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('vendor') }}</div>
    @endif

    @if($apiError ?? false)
        <div class="alert alert-danger" role="alert">Unable to retrieve vendor data from KTM Vendor Master Database. Please check the database connection and vendor master configuration.</div>
    @endif

    <div class="card shadow border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('officer.vendor-registry') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label for="searchKeyword" class="form-label fw-bold">Search Vendor</label>
                    <input type="text"
                           id="searchKeyword"
                           name="searchKeyword"
                           class="form-control"
                           value="{{ $searchKeyword }}"
                           placeholder="Search by Supplier ID, Company Name, or Company Registration Number">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                    <a href="{{ route('officer.vendor-registry') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if($noRecords ?? false)
        <div class="alert alert-warning" role="alert">No vendor record found.</div>
    @else
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Registered Vendors</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Supplier ID</th>
                                <th>Company Registration No.</th>
                                <th>Company Name</th>
                                <th>Contact Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vendors as $vendor)
                                <tr>
                                    <td>{{ $vendor->supplierID }}</td>
                                    <td>{{ $vendor->supplierCompRegNo ?? '—' }}</td>
                                    <td>{{ $vendor->supplierCompName ?? '—' }}</td>
                                    <td>
                                        @php
                                            $status = $vendor->supplierCtcStatus ?? '';
                                            $badgeClass = in_array(strtolower($status), ['active', 'verified'], true) ? 'bg-success' : 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $vendor->supplierCtcStatus ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('officer.vendor-registry.show', $vendor->supplierID) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye me-1"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endif

@endsection
