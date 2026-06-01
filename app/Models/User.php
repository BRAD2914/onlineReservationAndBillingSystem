<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function createdBookings()
    {
        return $this->hasMany(Booking::class, 'created_by_user_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isSystemAdmin()
    {
        return $this->role === 'system_admin';
    }

    public function isFrontDesk()
    {
        return $this->role === 'front_desk';
    }

    public function isGuest()
    {
        return $this->role === 'guest';
    }

    public function hasFullAccess()
    {
        return in_array($this->role, ['system_admin', 'admin']);
    }

    public function canAccessAdminFeatures()
    {
        return in_array($this->role, ['system_admin', 'admin']);
    }

    public function canAccessFrontDeskFeatures()
    {
        return in_array($this->role, ['system_admin', 'admin', 'front_desk']);
    }
}
