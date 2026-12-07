@extends('layouts.vendor')

@section('title', 'Delivery Orders')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Delivery Orders</h2>
        <a href="{{ route('delivery.create') }}" class="btn btn-primary">+ Submit New DO</a>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $collection->count() ?? 0 }}</div>
            <div class="stat-label">Total DOs</div>
        </div>
        <div class="stat-card" style="background: #FFF3E0;">
            <div class="stat-value">{{ $collection->where('Status', 'submitted')->count() ?? 0 }}</div>
            <div class="stat-label">Submitted</div>
        </div>
        <div class="stat-card" style="background: #E8F5E9;">
            <div class="stat-value">{{ $collection->where('Status', 'approved')->count() ?? 0 }}</div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-card" style="background: #FFEBEE;">
            <div class="stat-value">{{ $collection->where('Status', 'rejected')->count() ?? 0 }}</div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>

    <!-- Search Bar -->
<div class="search-container">
    <form method="GET" action="{{ route('delivery.list') }}" class="flex" style="gap: 10px;">
        <input type="text" name="search" class="form-control" style="flex: 1; min-width: 250px;" 
               placeholder="🔍 Search by DO Number, PO Number, Status..." 
               value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Search</button>
        @if(request('search'))
            <a href="{{ route('delivery.list') }}" class="btn btn-secondary">Clear</a>
        @endif
    </form>
</div>

<!-- Show search results info -->
@if(request('search'))
    <p style="margin: 10px 0; color: #666;">
        Showing results for: <strong>"{{ request('search') }}"</strong>
        ({{ $collection->count() }} results found)
    </p>
@endif

    <!-- Delivery Orders Table -->
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>DO Number</th>
                    <th>PO Number</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($collection ?? [] as $do)
                <tr>
                    <td>{{ $do->DO_Number ?? 'N/A' }}</td>
                    <td>{{ $do->PO_Number ?? 'N/A' }}</td>
                    <td>
                        @if($do->Status == 'submitted')
                            <span class="badge badge-submitted">SUBMITTED</span>
                        @elseif($do->Status == 'under_review')
                            <span class="badge badge-under_review">UNDER REVIEW</span>
                        @elseif($do->Status == 'approved')
                            <span class="badge badge-approved">APPROVED</span>
                        @elseif($do->Status == 'rejected')
                            <span class="badge badge-rejected">REJECTED</span>
                        @elseif($do->Status == 'paid')
                            <span class="badge badge-paid">PAID</span>
                        @else
                            <span class="badge" style="background: #666; color: white;">{{ $do->Status }}</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($do->Created_Date)->format('d-m-Y H:i') }}</td>
                    <td>
                        <a href="{{ route('delivery.show', $do->DO_ID) }}" class="btn btn-secondary btn-sm">View</a>
                        @if(in_array($do->Status, ['submitted', 'rejected']))
                            <form method="POST" action="{{ route('delivery.destroy', $do->DO_ID) }}" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this DO?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px;">
                        No delivery orders found. Click "+ Submit New DO" to create your first one!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($collection) && method_exists($collection, 'links'))
        <div class="pagination">
            {{ $collection->appends(request()->query())->links() }}
        </div>
    @endif
@endsection