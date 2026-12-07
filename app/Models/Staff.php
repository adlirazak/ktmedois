<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'Staff_ID';
    public $timestamps = false;

    protected $fillable = [
        'User_ID',
        'Staff_Name',
        'Contact',
        'Department',
        'Status',
    ];

    // Relationship to User
    public function user()
    {
        return $this->belongsTo(User::class, 'User_ID', 'User_ID');
    }

    // Relationship to Delivery Orders (assigned to this staff)
    public function assignedDOs()
    {
        return $this->hasMany(DeliveryOrder::class, 'Staff_ID', 'Staff_ID');
    }
}