<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoice';
    protected $primaryKey = 'Invoice_ID';
    public $timestamps = false;

    protected $fillable = [
        'Invoice_Num', 
        'Description', 
        'DO_ID', 
        'Issue_Date', 
        'Subtotal', 
        'Tax', 
        'Credit_Note', 
        'Total', 
        'Status', 
        'Reason', 
        'Created_At',
        'Proof_Document_Path',  // <-- ADD THIS
        'Paid_At'               // <-- ADD THIS
    ];

    // EXISTING - Keep this
    public function items()
    {
        return $this->hasMany(ItemDetail::class, 'Invoice_ID', 'Invoice_ID');
    }

    // EXISTING - Keep this
    public function deliveryOrder()
    {
        return $this->belongsTo(DeliveryOrder::class, 'DO_ID', 'DO_ID');
    }

    // ========== ADD THESE NEW RELATIONSHIPS ==========

    // Supplier through delivery order
    public function supplier()
    {
        return $this->hasOneThrough(
            Supplier::class,
            DeliveryOrder::class,
            'DO_ID',        // Foreign key on delivery_order
            'Supplier_ID',  // Foreign key on supplier
            'DO_ID',        // Local key on invoice
            'Supplier_ID'   // Local key on delivery_order
        );
    }

    // ========== ADD THESE HELPER METHODS ==========

    // Check if invoice can be reviewed
    public function canBeReviewed()
    {
        return in_array($this->Status, ['submitted', 'finance_review', 'payment_processing']);
    }

    // Check if invoice is paid
    public function isPaid()
    {
        return $this->Status === 'paid';
    }

    // Check if invoice is pending
    public function isPending()
    {
        return in_array($this->Status, ['submitted', 'finance_review', 'payment_processing']);
    }

    // Get status badge class
    public function getStatusBadgeClass()
    {
        return match($this->Status) {
            'submitted' => 'badge-submitted',
            'finance_review' => 'badge-finance_review',
            'payment_processing' => 'badge-payment_processing',
            'paid' => 'badge-paid',
            'rejected' => 'badge-rejected',
            default => 'badge-secondary',
        };
    }
}