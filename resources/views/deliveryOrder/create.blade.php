@extends('layouts.vendor')

@section('title', 'Submit Delivery Order')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Submit New Delivery Order</h2>
        <a href="{{ route('delivery.list') }}" class="btn btn-secondary">← Back to List</a>
    </div>

    <p>Fill in the details below to submit a new delivery order.</p>

    <form method="POST" action="{{ route('delivery.insert') }}" enctype="multipart/form-data">
        @csrf

        <!-- PO Number -->
        <div class="form-group">
            <label for="poNumber">Purchase Order (PO) Number *</label>
            <input type="text" id="poNumber" name="PO_Number" class="form-control" 
                   placeholder="e.g., PO-2024-1234" required>
            @error('PO_Number')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- DO Document Upload -->
        <div class="form-group">
            <label>Upload DO Document *</label>
            <div class="file-upload-box">
                <input type="file" name="DO_File" accept=".pdf,.jpg,.jpeg,.png" required>
                <small>Accepted formats: PDF, JPG, PNG (Max 10MB)</small>
            </div>
            @error('DO_File')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Proof of Delivery Upload -->
        <div class="form-group">
            <label>Upload Proof of Delivery *</label>
            <div class="file-upload-box">
                <input type="file" name="PO_File" accept=".pdf,.jpg,.jpeg,.png" required>
                <small>Accepted formats: PDF, JPG, PNG (Max 10MB)</small>
            </div>
            @error('PO_File')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Select Customer -->
        <div class="form-group">
            <label for="customer">Select Customer *</label>
            <select id="customer" name="Cust_ID" class="form-control" required>
                <option value="">-- Select Customer --</option>
                @foreach($customers ?? [] as $customer)
                    <option value="{{ $customer->Cust_ID }}">{{ $customer->Cust_Name }}</option>
                @endforeach
            </select>
            @error('Cust_ID')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Buttons -->
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Submit DO</button>
            <a href="{{ route('delivery.list') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection