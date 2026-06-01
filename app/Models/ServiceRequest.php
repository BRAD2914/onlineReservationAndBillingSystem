<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $table = 'service_requests';

    protected $fillable = [
        'booking_id',
        'service_id',       // FK to catalog.id
        'created_by_user_id',
        'service_type',
        'description',
        'amount',
        'status',
        'staff_notes',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function catalogItem()
    {
        return $this->belongsTo(Catalog::class, 'service_id');
    }

    // backward-compat alias
    public function service()
    {
        return $this->catalogItem();
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
