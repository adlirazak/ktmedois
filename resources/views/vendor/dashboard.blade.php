@extends('layouts.vendor')

@section('title', 'Dashboard')

@section('content')
    <h2>Vendor Dashboard</h2>
    <p>Welcome back, {{ Auth::user()->Username }}! Manage your Delivery Orders and Invoices below.</p>

    <!-- Vendor Information -->
    <div class="vendor-info">
        <div class="vendor-info-item">
            <div class="label">Vendor ID</div>
            <div class="value">{{ $supplier->Supplier_ID ?? 'N/A' }}</div>
        </div>
        <div class="vendor-info-item">
            <div class="label">Company Name</div>
            <div class="value">{{ $supplier->Supplier_Name ?? 'N/A' }}</div>
        </div>
        <div class="vendor-info-item">
            <div class="label">Vendor Number</div>
            <div class="value">{{ $supplier->Vendor_Number ?? 'N/A' }}</div>
        </div>
        <div class="vendor-info-item">
            <div class="label">Contact Person</div>
            <div class="value">{{ $supplier->Contact_Person ?? 'N/A' }}</div>
        </div>
        <div class="vendor-info-item">
            <div class="label">Phone</div>
            <div class="value">{{ $supplier->Phone ?? 'N/A' }}</div>
        </div>
        <div class="vendor-info-item">
            <div class="label">Status</div>
            <div class="value">
                @if($supplier && $supplier->Status == 'active')
                    <span class="badge badge-approved">ACTIVE</span>
                @else
                    <span class="badge badge-rejected">INACTIVE</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $totalDO }}</div>
            <div class="stat-label">Total Delivery Orders</div>
        </div>
        <div class="stat-card" style="background: #FFF3E0;">
            <div class="stat-value">{{ $pendingDO }}</div>
            <div class="stat-label">Pending Orders</div>
        </div>
        <div class="stat-card" style="background: #E8F5E9;">
            <div class="stat-value">{{ $totalInvoice }}</div>
            <div class="stat-label">Total Invoices</div>
        </div>
        <div class="stat-card" style="background: #E8EAF6;">
            <div class="stat-value">{{ $doStatuses->count() }}</div>
            <div class="stat-label">DO Statuses</div>
        </div>
    </div>

    <!-- DO Status Distribution -->
    @if($doStatuses->count() > 0)
    <h3>📊 Delivery Order Status</h3>
    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
        @foreach($doStatuses as $status => $count)
            <div style="padding: 10px 20px; background: #f0f4ff; border-radius: 8px; border-left: 4px solid var(--primary-blue);">
                <span style="font-weight: bold;">{{ ucfirst($status) }}</span>
                <span style="font-size: 1.2rem; font-weight: bold; color: var(--primary-blue); margin-left: 10px;">{{ $count }}</span>
            </div>
        @endforeach
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="mt-20" style="display: flex; gap: 20px; flex-wrap: wrap;">
        <a href="{{ route('delivery.create') }}" class="btn btn-primary">📝 Submit New DO</a>
        <a href="{{ route('delivery.list') }}" class="btn btn-secondary">📋 View All DOs</a>
        <a href="{{ route('invoice.index') }}" class="btn btn-warning">🧾 Manage Invoices</a>
    </div>
@endsection