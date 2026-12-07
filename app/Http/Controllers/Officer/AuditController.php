<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        // Filter by module
        if ($request->module) {
            $query->where('Module', 'LIKE', "%{$request->module}%");
        }

        // Filter by action
        if ($request->action) {
            $query->where('Action', 'LIKE', "%{$request->action}%");
        }

        // Filter by status
        if ($request->status) {
            $query->where('Status', $request->status);
        }

        // Filter by date range
        if ($request->date_from) {
            $query->whereDate('Timestamp', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('Timestamp', '<=', $request->date_to);
        }

        $auditLogs = $query->orderBy('Timestamp', 'desc')->paginate(30);

        return view('officer.audit.index', compact('auditLogs'));
    }

    public function exportCsv(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->module) {
            $query->where('Module', 'LIKE', "%{$request->module}%");
        }

        if ($request->action) {
            $query->where('Action', 'LIKE', "%{$request->action}%");
        }

        if ($request->status) {
            $query->where('Status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('Timestamp', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('Timestamp', '<=', $request->date_to);
        }

        $logs = $query->orderBy('Timestamp', 'desc')->get();

        $filename = 'audit_log_' . date('Ymd_His') . '.csv';

        return response()->stream(
            function() use ($logs) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['Timestamp', 'Username', 'Module', 'Action', 'Description', 'Status', 'Affected Record']);
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        $log->Timestamp,
                        $log->Username ?? 'N/A',
                        $log->Module ?? 'N/A',
                        $log->Action,
                        $log->Description ?? 'N/A',
                        $log->Status ?? 'Success',
                        $log->Affected_Record ?? 'N/A',
                    ]);
                }
                fclose($handle);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename={$filename}",
            ]
        );
    }

    public function exportPdf(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->module) {
            $query->where('Module', 'LIKE', "%{$request->module}%");
        }

        if ($request->action) {
            $query->where('Action', 'LIKE', "%{$request->action}%");
        }

        if ($request->status) {
            $query->where('Status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('Timestamp', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('Timestamp', '<=', $request->date_to);
        }

        $logs = $query->orderBy('Timestamp', 'desc')->get();
        
        $pdf = Pdf::loadView('officer.audit.export_pdf', compact('logs'));
        
        return $pdf->download('audit_log_' . date('Ymd_His') . '.pdf');
    }
}