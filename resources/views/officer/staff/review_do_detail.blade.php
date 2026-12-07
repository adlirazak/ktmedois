@extends('layouts.officer')

@section('title', 'Review DO - ' . $deliveryOrder->DO_Number)

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Review DO - {{ $deliveryOrder->DO_Number }}</title>
    <style>
        :root { --primary-blue: #003399; --accent-yellow: #FFCC00; --white: #ffffff; --light-gray: #f4f7f6; --text-dark: #333; --border-color: #ddd; --error-red: #d32f2f; --success-green: #2e7d32; --warning-orange: #ff9800; }
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        body { background-color: var(--light-gray); color: var(--text-dark); min-height: 100vh; }
        header { background-color: var(--primary-blue); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo-container { display: flex; align-items: center; gap: 15px; }
        .logo-img { width: 80px; height: 50px; background: white; border-radius: 5px; border: 2px solid var(--accent-yellow); padding: 2px; }
        .system-title { font-size: 1.5rem; font-weight: bold; }
        .system-title span { color: var(--accent-yellow); }
        main { padding: 40px; max-width: 1200px; margin: 0 auto; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid var(--accent-yellow); }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .alert-error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        .alert-warning { background: #fff3cd; border: 1px solid #ffeeba; color: #856404; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.9rem; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-success { background: var(--success-green); color: white; }
        .btn-danger { background: var(--error-red); color: white; }
        .btn-warning { background: var(--warning-orange); color: white; }
        .btn-secondary { background: #666; color: white; }
        .btn-primary { background: var(--primary-blue); color: white; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; display: inline-block; }
        .badge-under_review { background: #FF9800; color: white; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-control { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: var(--primary-blue); color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid var(--border-color); }
        .card { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .flex { display: flex; gap: 20px; flex-wrap: wrap; }
        .flex-1 { flex: 1; min-width: 300px; }
        h2 { color: var(--primary-blue); margin-bottom: 20px; border-bottom: 2px solid var(--light-gray); padding-bottom: 10px; }
        h3 { margin: 20px 0 10px 0; color: var(--primary-blue); }
        .mt-20 { margin-top: 20px; }
        .mb-20 { margin-bottom: 20px; }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="https://www.bernama.com/storage/photos/b2b32fe44095c63a213df09421007c3f64a8454176890" class="logo-img">
            <div class="system-title">KTM <span>eDOIS</span> | Review DO</div>
        </div>
        <div>
            <span>👤 {{ Auth::user()->Username }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 15px;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer;">Logout</button>
            </form>
        </div>
    </header>

   
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Review Delivery Order</h2>
                <span class="badge badge-under_review">UNDER REVIEW</span>
            </div>

            <div class="flex">
                <div class="card flex-1">
                    <h3>📄 DO Details</h3>
                    <table>
                        <tr><td><strong>DO Number:</strong></td><td>{{ $deliveryOrder->DO_Number }}</td></tr>
                        <tr><td><strong>PO Number:</strong></td><td>{{ $deliveryOrder->PO_Number }}</td></tr>
                        <tr><td><strong>Created:</strong></td><td>{{ \Carbon\Carbon::parse($deliveryOrder->Created_Date)->format('d-m-Y H:i') }}</td></tr>
                    </table>
                </div>

                <div class="card flex-1">
                    <h3>🏢 Supplier</h3>
                    <table>
                        <tr><td><strong>Name:</strong></td><td>{{ $deliveryOrder->supplier->Supplier_Name ?? 'N/A' }}</td></tr>
                        <tr><td><strong>Contact:</strong></td><td>{{ $deliveryOrder->supplier->Phone ?? 'N/A' }}</td></tr>
                        <tr><td><strong>Email:</strong></td><td>{{ $deliveryOrder->supplier->Email ?? 'N/A' }}</td></tr>
                        <tr><td><strong>Vendor #:</strong></td><td>{{ $deliveryOrder->supplier->Vendor_Number ?? 'N/A' }}</td></tr>
                    </table>
                </div>
            </div>

            <!-- Documents -->
<div class="card">
    <h3 class="card-title">📎 Attached Documents</h3>
    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        @if($deliveryOrder->DO_Link)
            <a href="{{ route('delivery.file', ['id' => $deliveryOrder->DO_ID, 'type' => 'do']) }}" target="_blank" class="btn btn-secondary">📄 View DO Document</a>
        @else
            <span>No DO document attached</span>
        @endif
        @if($deliveryOrder->Proof_Link)
            <a href="{{ route('delivery.file', ['id' => $deliveryOrder->DO_ID, 'type' => 'proof']) }}" target="_blank" class="btn btn-secondary">📷 View Proof of Delivery</a>
        @else
            <span>No proof of delivery attached</span>
        @endif
    </div>
</div>
            <!-- Review Actions -->
@if($deliveryOrder->Status == 'submitted')
<!-- Assign Reviewer Section -->
<div class="card">
    <h3 class="card-title">👤 Assign Reviewer</h3>
    <form method="POST" action="{{ route('officer.do.assign', $deliveryOrder->DO_ID) }}">
        @csrf
        <div class="flex">
            <div class="flex-1">
                <div class="form-group">
                    <label>Select Officer:</label>
                    <select name="staff_id" class="form-control" required>
                        <option value="">-- Select Officer --</option>
                        @foreach($availableOfficers as $officer)
                            <option value="{{ $officer->User_ID }}">{{ $officer->Username }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex-1">
                <div class="form-group">
                    <label>Remarks:</label>
                    <input type="text" name="remarks" class="form-control" placeholder="Optional remarks">
                </div>
            </div>
            <div style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-primary">Assign Officer</button>
            </div>
        </div>
    </form>
</div>
@endif

@if($deliveryOrder->Status == 'under_review')
<div class="flex">
    <!-- Approve Form -->
    <div class="card flex-1" style="border: 2px solid var(--success-green);">
        <h3 class="card-title" style="color: #2e7d32;">✅ Approve DO</h3>
        <form method="POST" action="{{ route('officer.staff.approve', $deliveryOrder->DO_ID) }}">
            @csrf
            <div class="form-group">
                <label>Remarks:</label>
                <input type="text" name="remarks" class="form-control" placeholder="Optional remarks">
            </div>
            <button type="submit" class="btn btn-success">✓ Approve DO</button>
        </form>
    </div>

    <!-- Reject Form -->
    <div class="card flex-1" style="border: 2px solid var(--error-red);">
        <h3 class="card-title" style="color: #c62828;">❌ Reject DO</h3>
        <form method="POST" action="{{ route('officer.staff.reject', $deliveryOrder->DO_ID) }}" onsubmit="return confirm('Are you sure you want to REJECT this DO?');">
            @csrf
            <div class="form-group">
                <label>Rejection Reason:</label>
                <textarea name="rejection_reason" class="form-control" rows="3" required placeholder="Explain why this DO is rejected (min 10 characters)"></textarea>
            </div>
            <button type="submit" class="btn btn-danger">✗ Reject DO</button>
        </form>
    </div>
</div>
@endif

<!-- Forward to Finance - Only show when DO is approved -->
@if($deliveryOrder->Status == 'approved')
<div class="card" style="border: 2px solid var(--warning-orange); background: #FFF8E1;">
    <h3 class="card-title" style="color: var(--warning-orange);">💰 Forward to Finance</h3>
    <p style="margin-bottom: 15px; color: #666;">
        ✅ This DO has been approved. Forward it to Finance for payment processing.
    </p>
    <form method="POST" action="{{ route('officer.staff.forward-finance', $deliveryOrder->DO_ID) }}">
        @csrf
        <div class="flex">
            <div class="flex-1">
                <div class="form-group">
                    <label>Finance Remarks:</label>
                    <input type="text" name="remarks" class="form-control" placeholder="Add instructions for finance team">
                </div>
            </div>
            <div style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-warning">📤 Forward to Finance</button>
            </div>
        </div>
    </form>
</div>
@endif

            <!-- Back -->
            <div class="mt-20">
                <a href="{{ route('officer.staff.my-reviews') }}" class="btn btn-secondary">← Back to My Reviews</a>
            </div>
      
</body>
</html>

@endsection