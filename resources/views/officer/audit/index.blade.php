@extends('layouts.officer')

@section('title', 'Audit Trail')

@section('content')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Audit Trail</title>
    <style>
        :root { --primary-blue: #003399; --accent-yellow: #FFCC00; --white: #ffffff; --light-gray: #f4f7f6; --text-dark: #333; --border-color: #ddd; }
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        body { background-color: var(--light-gray); color: var(--text-dark); min-height: 100vh; }
        header { background-color: var(--primary-blue); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo-container { display: flex; align-items: center; gap: 15px; }
        .logo-img { width: 80px; height: 50px; background: white; border-radius: 5px; border: 2px solid var(--accent-yellow); padding: 2px; }
        .system-title { font-size: 1.5rem; font-weight: bold; }
        .system-title span { color: var(--accent-yellow); }
        .taskbar { background-color: #002266; display: flex; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .taskbar-nav { display: flex; list-style: none; width: 100%; }
        .taskbar-item { flex: 1; text-align: center; }
        .taskbar-link { display: flex; align-items: center; justify-content: center; padding: 15px 20px; color: rgba(255,255,255,0.9); text-decoration: none; font-weight: 500; border-bottom: 3px solid transparent; }
        .taskbar-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .taskbar-link.active { color: var(--accent-yellow); border-bottom-color: var(--accent-yellow); background: rgba(255,204,0,0.1); }
        main { padding: 40px; max-width: 1400px; margin: 0 auto; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid var(--accent-yellow); }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.85rem; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-primary { background: var(--primary-blue); color: white; }
        .btn-success { background: #2e7d32; color: white; }
        .btn-secondary { background: #666; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: var(--primary-blue); color: white; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid var(--border-color); }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; display: inline-block; background: #eee; color: #333; }
        .form-control { padding: 8px; border: 1px solid var(--border-color); border-radius: 4px; }
        .form-group { display: inline-block; margin-right: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.85rem; }
        h2 { color: var(--primary-blue); margin-bottom: 20px; border-bottom: 2px solid var(--light-gray); padding-bottom: 10px; }
        .flex { display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; }
        .mt-20 { margin-top: 20px; }
        .pagination { margin-top: 20px; }
    </style>
</head>
<body>
    

  
             <h2>🔍 Audit Trail</h2>
    <p>Complete record of all actions performed in the system.</p>

    <!-- Export Buttons -->
    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px;">
        <a href="{{ route('officer.audit.export-pdf') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn btn-danger">
            📄 Export PDF
        </a>
        <a href="{{ route('officer.audit.export-csv') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn btn-success">
            📥 Export CSV
        </a>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('officer.audit.index') }}" class="flex" style="margin-bottom: 20px; flex-wrap: wrap;">
        <div class="form-group">
            <label>Module:</label>
            <select name="module" class="form-control">
                <option value="">All</option>
                <option value="DO" {{ request('module') == 'DO' ? 'selected' : '' }}>DO</option>
                <option value="Invoice" {{ request('module') == 'Invoice' ? 'selected' : '' }}>Invoice</option>
                <option value="Auth" {{ request('module') == 'Auth' ? 'selected' : '' }}>Auth</option>
            </select>
        </div>
        <div class="form-group">
            <label>Action:</label>
            <select name="action" class="form-control">
                <option value="">All</option>
                <option value="ASSIGN" {{ request('action') == 'ASSIGN' ? 'selected' : '' }}>Assign</option>
                <option value="APPROVE" {{ request('action') == 'APPROVE' ? 'selected' : '' }}>Approve</option>
                <option value="REJECT" {{ request('action') == 'REJECT' ? 'selected' : '' }}>Reject</option>
                <option value="FORWARD" {{ request('action') == 'FORWARD' ? 'selected' : '' }}>Forward</option>
                <option value="PROCESS" {{ request('action') == 'PROCESS' ? 'selected' : '' }}>Process</option>
                <option value="PAID" {{ request('action') == 'PAID' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>
        <div class="form-group">
            <label>Status:</label>
            <select name="status" class="form-control">
                <option value="">All</option>
                <option value="Success" {{ request('status') == 'Success' ? 'selected' : '' }}>Success</option>
                <option value="Warning" {{ request('status') == 'Warning' ? 'selected' : '' }}>Warning</option>
                <option value="Failed" {{ request('status') == 'Failed' ? 'selected' : '' }}>Failed</option>
            </select>
        </div>
        <div class="form-group">
            <label>Date From:</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="form-group">
            <label>Date To:</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="form-group" style="display: flex; gap: 5px; align-items: flex-end;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('officer.audit.index') }}" class="btn btn-secondary">Clear</a>
        </div>
    </form>

    <!-- Audit Table -->
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Username</th>
                    <th>Module</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Affected Record</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $log)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($log->Timestamp)->format('d-m-Y H:i:s') }}</td>
                    <td>{{ $log->Username ?? 'N/A' }}</td>
                    <td>
                        <span class="badge" style="background: #e3f2fd; color: #1565C0; font-weight: bold;">
                            {{ $log->Module ?? 'N/A' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge" style="background: #f5f5f5; color: #333; border: 1px solid #ddd;">
                            {{ $log->Action }}
                        </span>
                    </td>
                    <td style="max-width: 200px; word-wrap: break-word;">{{ $log->Description ?? 'N/A' }}</td>
                    <td>
                        @if($log->Status == 'Success')
                            <span class="badge" style="background: #4CAF50; color: white;">✓ Success</span>
                        @elseif($log->Status == 'Warning')
                            <span class="badge" style="background: #FF9800; color: white;">⚠ Warning</span>
                        @elseif($log->Status == 'Failed')
                            <span class="badge" style="background: #f44336; color: white;">✗ Failed</span>
                        @else
                            <span class="badge" style="background: #666; color: white;">{{ $log->Status }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background: #e8f5e9; color: #2e7d32;">
                            {{ $log->Affected_Record ?? 'N/A' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px;">No audit records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $auditLogs->appends(request()->query())->links() }}
    </div>

@endsection