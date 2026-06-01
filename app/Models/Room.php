<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_number',
        'room_type',
        'rate_per_night',
        'capacity',
        'status',
        'block_reason',
        'blocked_from',
        'blocked_until',
        'auto_unblock',
        'description',
        'floor',
        'image',
        'price_history',
    ];

    protected $casts = [
        'rate_per_night' => 'decimal:2',
        'price_history'  => 'array',
        'amenity_ids'    => 'array',
    ];

    public function getAmenities()
    {
        // Load amenity records from amenities_and_services by stored IDs
        $ids = $this->amenity_ids ?? [];
        if (empty($ids)) return collect();
        return Catalog::whereIn('id', $ids)->where('type', 'amenity')->ordered()->get();
    }

    public function syncAmenities(array $ids): void
    {
        $this->update(['amenity_ids' => array_values(array_unique(array_map('intval', $ids)))]);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'room_number', 'room_number');
    }

    public function recordPriceChange(?float $oldRate, float $newRate): void
    {
        if ($oldRate !== null && (float) $oldRate === (float) $newRate) {
            return;
        }

        $history   = $this->price_history ?? [];
        $history[] = [
            'old_rate'   => $oldRate,
            'new_rate'   => $newRate,
            'changed_by' => auth()->id(),
            'changed_at' => now()->toDateTimeString(),
        ];

        $this->update(['price_history' => $history]);
    }

    public function isAvailable()
    {
        return $this->status === 'available';
    }

    public function isOccupied()
    {
        return $this->status === 'occupied';
    }

    public function isBlocked()
    {
        return $this->status === 'blocked';
    }

    public function canBeBooked()
    {
        return in_array($this->status, ['available']);
    }

    // check if room is available for the given date range
    // allows same-day turnover so check-in on the same day as another checkout is fine
    // conflict only happens if: existing check-in < new check-out AND existing check-out > new check-in
    // NOTE: only 'confirmed' and 'checked_in' bookings block the room.
    // 'pending' online bookings do NOT block — first to pay wins.
    public function isAvailableForDates($checkIn, $checkOut, $checkInTime = '14:00', $checkOutTime = '12:00', $excludeBookingId = null)
    {
        $query = $this->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])   // only confirmed/active bookings block
            ->where(function($q) use ($checkIn, $checkOut) {
                // only flag as conflict if dates truly overlap
                $q->where('check_in', '<', $checkOut)
                  ->where('check_out', '>', $checkIn);
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->count() === 0;
    }

    // get all available rooms for a date range, skips blocked and maintenance
    public static function getAvailableRoomsForDates($checkIn, $checkOut)
    {
        return self::whereIn('status', ['available'])
            ->get()
            ->filter(function($room) use ($checkIn, $checkOut) {
                return $room->isAvailableForDates($checkIn, $checkOut);
            });
    }
}
