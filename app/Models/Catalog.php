<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    protected $table = 'amenities_and_services';

    protected $fillable = [
        'type', 'name', 'category', 'description',
        'price', 'unit', 'icon', 'is_active', 'sort_order', 'created_by_user_id',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // ── Relationships ─────────────────────────────────────────────────

    public function rooms()
    {
        // Rooms that include this amenity (via JSON amenity_ids column)
        return Room::whereJsonContains('amenity_ids', $this->id)->get();
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'service_id');
    }

    // ── Scopes ────────────────────────────────────────────────────────

    public function scopeAmenities($query)
    {
        return $query->where('type', 'amenity');
    }

    public function scopeServices($query)
    {
        return $query->where('type', 'service');
    }

    public function scopeChargeable($query)
    {
        return $query->where('price', '>', 0);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    public function isAmenity(): bool { return $this->type === 'amenity'; }
    public function isService(): bool { return $this->type === 'service'; }
    public function isIncluded(): bool { return (float) $this->price === 0.0; }
    public function isChargeable(): bool { return (float) $this->price > 0; }

    public static function getServiceCategories(): array
    {
        return [
            'room_service'   => 'Room Service',
            'laundry'        => 'Laundry & Cleaning',
            'extras'         => 'Extras & Add-ons',
            'transportation' => 'Transportation',
            'other'          => 'Other Services',
        ];
    }

    public function getCategoryNameAttribute(): string
    {
        if ($this->type === 'amenity') return 'Amenity';
        return self::getServiceCategories()[$this->category]
            ?? ucfirst(str_replace('_', ' ', $this->category));
    }
}
