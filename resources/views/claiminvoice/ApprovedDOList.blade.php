@extends('layouts.vendor')

@section('title', 'Invoice Management')

@section('content')
    <h2>Invoice Claims</h2>
    <p>Manage your invoice claims from approved Delivery Orders.</p>

    <!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $approvedDOs ?? 0 }}</div>
        <div class="stat-label">Approved DOs</div>
    </div>
    <div class="stat-card" style="background: #E8F5E9;">
        <div class="stat-value">{{ $withProof ?? 0 }}</div>
        <div class="stat-label">With Proof Uploaded</div>
    </div>
    <div class="stat-card" style="background: #FFF3E0;">
        <div class="stat-value">{{ $pendingClaims ?? 0 }}</div>
        <div class="stat-label">Pending Claims</div>
    </div>
    <div class="stat-card" style="background: #E8EAF6;">
        <div class="stat-value">{{ $approvedClaims ?? 0 }}</div>
        <div class="stat-label">Approved Claims</div>
    </div>
</div>

    <!-- Search Bar -->
    <div class="search-container">
        <form method="GET" action="{{ route('invoice.index') }}" class="flex" style="gap: 10px;">
            <input type="text" name="search" class="form-control" style="flex: 1; min-width: 250px;" 
                   placeholder="🔍 Search by DO number, PO number or customer..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Search</button>
            @if(request('search'))
                <a href="{{ route('invoice.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>
    </div>

    <!-- Invoice Table -->
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>DO Number</th>
                    <th>PO Number</th>
                    <th>Customer</th>
                    <th>Assigned Staff</th>
                    <th>Date Created</th>
                    <th>Status</th>
                    <th>Claim Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deliveryOrders ?? [] as $index => $do)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $do->DO_Number ?? 'N/A' }}</td>
                    <td>{{ $do->PO_Number ?? 'N/A' }}</td>
                    <td>{{ $do->customer->Cust_Name ?? 'N/A' }}</td>
                    <td>{{ $do->staff->Staff_Name ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($do->Created_Date)->format('d-m-Y') }}</td>
                    <td>
                        @if($do->Status == 'approved')
                            <span class="badge badge-approved">APPROVED</span>
                        @else
                            <span class="badge badge-submitted">{{ strtoupper($do->Status) }}</span>
                        @endif
                    </td>
                    <td>
    @if($do->invoice)
        @php
            $status = strtolower($do->invoice->Status);
        @endphp
        @if($status == 'paid')
            <span class="badge badge-paid">PAID</span>
        @elseif($status == 'submitted')
            <span class="badge badge-submitted">SUBMITTED</span>
        @elseif($status == 'finance_review')
            <span class="badge badge-finance_review">FINANCE REVIEW</span>
        @elseif($status == 'payment_processing')
            <span class="badge badge-payment_processing">PROCESSING</span>
        @elseif($status == 'rejected')
            <span class="badge badge-rejected">REJECTED</span>
        @else
            <span class="badge" style="background: #666; color: white;">{{ $do->invoice->Status }}</span>
        @endif
    @else
        <span class="badge" style="background: #666; color: white;">NO CLAIM</span>
    @endif
</td>

                    <td>
    @if($do->Status == 'approved' && !$do->invoice)
        <a href="{{ route('invoice.create', $do->DO_ID) }}" class="btn btn-primary btn-sm">Make Claim</a>
    @elseif($do->invoice && $do->invoice->Status == 'rejected')
        <a href="{{ route('invoice.create', $do->DO_ID) }}" class="btn btn-warning btn-sm">Resubmit</a>
    @elseif($do->invoice)
        <span class="badge" style="background: #666; color: white;">Claimed</span>
    @else
        <span class="badge" style="background: #666; color: white;">N/A</span>
    @endif
</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 30px;">
                        No approved Delivery Orders available for invoicing.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection