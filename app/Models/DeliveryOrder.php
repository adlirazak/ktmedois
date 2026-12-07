<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrder extends Model
{
    protected $table = 'delivery_order';
    protected $primaryKey = 'DO_ID';
    public $timestamps = false;

    protected $fillable = [
        'Cust_ID',
        'Supplier_ID',
        'DO_Number',
        'PO_Number',
        'Staff_ID',
        'DO_Link',
        'Proof_Link',
        'Status',
        'Reason',
        'Created_Date',
        'Amount'  // <-- ADD THIS
    ];

    // EXISTING - Keep this
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'DO_ID', 'DO_ID');
    }

    // EXISTING - Keep this
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'Cust_ID', 'Cust_ID');
    }

    // ========== ADD THESE NEW RELATIONSHIPS ==========

    // Supplier relationship
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'Supplier_ID', 'Supplier_ID');
    }

    // Staff (reviewer) relationship - User who reviews
    public function staff()
    {
        return $this->belongsTo(User::class, 'Staff_ID', 'User_ID');
    }

    // Submitter (vendor who created) relationship
    public function submitter()
    {
        return $this->belongsTo(User::class, 'Created_By', 'User_ID');
    }

    // Invoice relationship (one DO has one invoice)
    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'DO_ID', 'DO_ID');
    }

    // ========== ADD THESE HELPER METHODS ==========

    // Check if DO can be reviewed
    public function canBeReviewed()
    {
        return in_array($this->Status, ['submitted', 'under_review']);
    }

    // Check if DO is approved
    public function isApproved()
    {
        return $this->Status === 'approved';
    }

    // Check if DO is pending
    public function isPending()
    {
        return $this->Status === 'submitted' || $this->Status === 'under_review';
    }
}