@extends('layouts.vendor')

@section('title', 'View Delivery Order')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Delivery Order Details</h2>
        <a href="{{ route('delivery.list') }}" class="btn btn-secondary">← Back to List</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <!-- DO Information -->
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
            <h3 style="margin-top: 0;">📄 Order Information</h3>
            <table style="width: 100%;">
                <tr><td><strong>DO Number:</strong></td><td>{{ $item->DO_Number ?? 'N/A' }}</td></tr>
                <tr><td><strong>PO Number:</strong></td><td>{{ $item->PO_Number ?? 'N/A' }}</td></tr>
                <tr><td><strong>Status:</strong></td><td>
                    @if($item->Status == 'submitted')
                        <span class="badge badge-submitted">SUBMITTED</span>
                    @elseif($item->Status == 'under_review')
                        <span class="badge badge-under_review">UNDER REVIEW</span>
                    @elseif($item->Status == 'approved')
                        <span class="badge badge-approved">APPROVED</span>
                    @elseif($item->Status == 'rejected')
                        <span class="badge badge-rejected">REJECTED</span>
                    @elseif($item->Status == 'paid')
                        <span class="badge badge-paid">PAID</span>
                    @else
                        <span class="badge" style="background: #666; color: white;">{{ $item->Status }}</span>
                    @endif
                </td></tr>
                <tr><td><strong>Created Date:</strong></td><td>{{ \Carbon\Carbon::parse($item->Created_Date)->format('d-m-Y H:i') }}</td></tr>
                @if($item->Reason)
                <tr><td><strong>Reason:</strong></td><td>{{ $item->Reason }}</td></tr>
                @endif
            </table>
        </div>

        <!-- Customer Information -->
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
            <h3 style="margin-top: 0;">🏢 Customer Information</h3>
            <table style="width: 100%;">
                <tr><td><strong>Customer Name:</strong></td><td>{{ $item->customer->Cust_Name ?? 'N/A' }}</td></tr>
                <tr><td><strong>Address:</strong></td><td>{{ $item->customer->Cust_Address ?? 'N/A' }}</td></tr>
                <tr><td><strong>Contact:</strong></td><td>{{ $item->customer->Contact ?? 'N/A' }}</td></tr>
            </table>
        </div>
    </div>

    <!-- Attached Documents -->
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 20px;">
        <h3 style="margin-top: 0;">📎 Attached Documents</h3>
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            @if($item->DO_Link)
                <a href="{{ route('delivery.file', ['id' => $item->DO_ID, 'type' => 'do']) }}" target="_blank" class="btn btn-secondary">📄 View DO Document</a>
            @else
                <span>No DO document attached</span>
            @endif
            @if($item->Proof_Link)
                <a href="{{ route('delivery.file', ['id' => $item->DO_ID, 'type' => 'proof']) }}" target="_blank" class="btn btn-secondary">📷 View Proof of Delivery</a>
            @else
                <span>No proof of delivery attached</span>
            @endif
        </div>
    </div>

    <!-- Actions -->
    @if(in_array($item->Status, ['submitted', 'rejected']))
    <div style="margin-top: 20px;">
        <form method="POST" action="{{ route('delivery.destroy', $item->DO_ID) }}" onsubmit="return confirm('Are you sure you want to delete this DO?')" style="display: inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑️ Delete DO</button>
        </form>
    </div>
    @endif
@endsection