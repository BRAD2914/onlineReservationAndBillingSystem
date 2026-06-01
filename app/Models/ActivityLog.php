<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'guest_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log($action, $description, $modelType = null, $modelId = null, $properties = [])
    {
        $userId  = auth()->guard('web')->check() ? auth()->guard('web')->id() : null;
        $guestId = auth()->guard('guest')->check() ? auth()->guard('guest')->id() : null;

        return self::create([
            'user_id'    => $userId,
            'guest_id'   => $guestId,
            'action'     => $action,
            'model_type' => $modelType,
            'model_id'   => $modelId,
            'description'=> $description,
            'properties' => $properties,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
