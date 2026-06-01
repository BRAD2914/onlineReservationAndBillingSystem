<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'created_by_user_id', 'guest_id', 'guest_name', 'room_number', 'room_type',
        'check_in', 'check_in_time', 'check_out', 'check_out_time',
        'status', 'room_rate', 'notes', 'booking_source'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'check_in_time' => 'datetime:H:i',
        'check_out_time' => 'datetime:H:i',
    ];

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
    
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function bill()
    {
        return $this->hasOne(Bill::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }
}
