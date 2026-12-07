<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;


class DeliveryOrderController extends Controller
{
    public function list(Request $request)
{
    $user = auth()->user();
    $supplier = Supplier::where('User_ID', $user->User_ID)->first();
    
    if (!$supplier) {
        return view('deliveryOrder.list', ['collection' => collect()]);
    }
    
    $search = $request->get('search');
    
    $query = DeliveryOrder::where('Supplier_ID', $supplier->Supplier_ID);
    
    // Apply search filter
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('DO_Number', 'LIKE', "%{$search}%")
              ->orWhere('PO_Number', 'LIKE', "%{$search}%")
              ->orWhere('Status', 'LIKE', "%{$search}%");
        });
    }
    
    $collection = $query->orderBy('Created_Date', 'desc')->get();
    
    // Calculate statistics
    $totalDO = $collection->count();
    $submittedDO = $collection->where('Status', 'submitted')->count();
    $approvedDO = $collection->where('Status', 'approved')->count();
    $rejectedDO = $collection->where('Status', 'rejected')->count();
    
    return view('deliveryOrder.list', compact(
        'collection', 
        'totalDO',
        'submittedDO',
        'approvedDO',
        'rejectedDO',
        'search'
    ));
}

    public function create()
    {
        $customers = Customer::all();
        return view('deliveryOrder.create', compact('customers'));
    }

    public function show(string $id)
    {
        $item = DeliveryOrder::findOrFail($id);
        return view('deliveryOrder.show', ['item' => $item]);
    }

    public function destroy(string $id)
    {
        date_default_timezone_set('Asia/Kuala_Lumpur');
        $user = Auth::user();
        $supplier = Supplier::where('User_ID', $user->User_ID)->first();

        if (!$supplier) {
            return redirect()->back()->with('error', 'Supplier profile not found.');
        }

        $delivery = DeliveryOrder::find($id);
        if ($delivery) {
            $delivery->delete();
            $affectedRecord = "[DeliveryOrder] supplier {$supplier->Supplier_ID} delete {$delivery->PO_Number}";

            AuditLog::create([
                'User_ID'         => $user->User_ID,
                'Action'          => 'DELETE',
                'Affected_Record' => $affectedRecord,
                'Timestamp'       => now(),
            ]);

            return redirect()->route('delivery.list')->with('success', 'Delivery Order deleted successfully.');
        }
        return redirect()->route('delivery.list')->with('error', 'Delivery Order not found.');
    }

    public function insert(Request $request)
{
    $user = Auth::user();
    $supplier = Supplier::where('User_ID', $user->User_ID)->first();

    if (!$supplier) {
        return redirect()->back()->with('error', 'Supplier profile not found.');
    }

    $validated = $request->validate([
        'PO_Number' => 'required|string|max:255',
        'DO_File'   => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        'PO_File'   => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        'Cust_ID'   => 'required|exists:customers,Cust_ID',
    ]);

    // Store files in storage
    $doPath = $request->file('DO_File')->store('delivery_orders', 'public');
    $poPath = $request->file('PO_File')->store('proof_of_delivery', 'public');

    // Generate DO Number
    $doNumber = 'DO-' . date('ymd') . rand(10000, 99999);

    DeliveryOrder::create([
        'Supplier_ID' => $supplier->Supplier_ID,
        'Cust_ID' => $request->Cust_ID,
        'DO_Number' => $doNumber,
        'PO_Number' => $request->PO_Number,
        'DO_Link' => $doPath,
        'Proof_Link' => $poPath,
        'Status' => 'submitted',
        'Created_Date' => now(),
        'Created_By' => $user->User_ID,
    ]);

    // Audit log
    AuditLog::log(
        $user->User_ID,
        'DO',
        'CREATE',
        "Created new DO: $doNumber",
        $doNumber
    );

    return redirect()->route('delivery.list')
        ->with('success', "Delivery Order $doNumber created successfully!");
}

    public function showFile($id, $type)
{
    $deliveryOrder = DeliveryOrder::findOrFail($id);
    
    if ($type === 'do') {
        $content = $deliveryOrder->DO_Link;
        $filename = 'DO_' . $deliveryOrder->DO_Number;
        $extension = 'pdf';
    } elseif ($type === 'proof') {
        $content = $deliveryOrder->Proof_Link;
        $filename = 'Proof_' . $deliveryOrder->DO_Number;
        $extension = 'png';
    } else {
        abort(404, 'Invalid file type.');
    }
    
    if (empty($content)) {
        abort(404, 'File not found.');
    }
    
    // Determine MIME type based on file extension
    $mimeTypes = [
        'pdf' => 'application/pdf',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'txt' => 'text/plain',
    ];
    
    // Try to detect from content
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_buffer($finfo, $content);
    finfo_close($finfo);
    
    // If detection fails, use extension
    if (!$mimeType || $mimeType == 'application/octet-stream') {
        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
    }
    
    // For images, set proper headers
    $headers = [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline; filename="' . $filename . '"',
        'Cache-Control' => 'public, max-age=86400',
    ];
    
    // For PDF, force download if inline doesn't work
    if ($extension === 'pdf') {
        $headers['Content-Disposition'] = 'inline; filename="' . $filename . '.pdf"';
    }
    
    return response($content, 200, $headers);
}


    public function checkPoNumber(Request $request)
    {
        $poNumber = $request->input('PO_Number');
        $exists = DeliveryOrder::where('PO_Number', $poNumber)->exists();
        return response()->json(['exists' => $exists]);
    }
}
