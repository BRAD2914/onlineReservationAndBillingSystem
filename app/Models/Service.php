<?php

namespace App\Models;

/**
 * Backward-compat alias — points to the unified catalog table, filtered to services.
 * Use Catalog::services() scope for new code.
 */
class Service extends Catalog
{
    protected static function booted(): void
    {
        static::addGlobalScope('service', fn($q) => $q->where('type', 'service'));
        static::creating(fn($m) => $m->type = 'service');
    }

    public static function getCategories(): array
    {
        return self::getServiceCategories();
    }
}
