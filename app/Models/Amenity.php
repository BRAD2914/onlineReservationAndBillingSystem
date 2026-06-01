<?php

namespace App\Models;

/**
 * Backward-compat alias — points to the unified catalog table, filtered to amenities.
 * Use Catalog::amenities() scope for new code.
 */
class Amenity extends Catalog
{
    protected static function booted(): void
    {
        static::addGlobalScope('amenity', fn($q) => $q->where('type', 'amenity'));
        static::creating(fn($m) => $m->type = 'amenity');
    }
}
