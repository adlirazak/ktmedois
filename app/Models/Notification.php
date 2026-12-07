<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'Notification_ID';
    public $timestamps = false;

    protected $fillable = [
        'User_ID', 
        'Type', 
        'Content', 
        'Status', 
        'Created_At', 
        'Read_At'
    ];

    // Relationship to user
    public function user()
    {
        return $this->belongsTo(User::class, 'User_ID', 'User_ID');
    }

    // Scope for unread notifications
    public function scopeUnread($query)
    {
        return $query->whereNull('Read_At');
    }

    // Mark as read
    public function markAsRead()
    {
        $this->Read_At = now();
        $this->save();
    }

    // Create a notification
    public static function send($userId, $content, $type = 'system')
    {
        return self::create([
            'User_ID' => $userId,
            'Type' => $type,
            'Content' => $content,
            'Status' => 'sent',
            'Created_At' => now(),
        ]);
    }
}