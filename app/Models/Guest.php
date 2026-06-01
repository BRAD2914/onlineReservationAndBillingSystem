<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Guest extends Authenticatable
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'address',
        'city',
        'state',
        'country',
        'zip_code',
        'date_of_birth',
        'id_type',
        'id_number',
        'nationality',
        'guest_type',
        'preferences',
        'notes',
        'email_verified_at',
        'email_verification_token',
        'terms_accepted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'email_verification_token',
    ];

    protected $casts = [
        'date_of_birth'      => 'date',
        'email_verified_at'  => 'datetime',
        'terms_accepted_at'  => 'datetime',
        'password'           => 'hashed',
    ];

    // auto-generate verification token when creating a new guest
    protected static function boot()
    {
        parent::boot();
        
        // generate token only if not already verified
        static::creating(function ($guest) {
            if (empty($guest->email_verification_token) && empty($guest->email_verified_at)) {
                $guest->email_verification_token = bin2hex(random_bytes(32));
            }
        });
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'guest_id');
    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'guest_id');
    }

    public function serviceRequests()
    {
        // services table has booking_id → bookings has guest_id
        return $this->hasManyThrough(
            ServiceRequest::class,
            Booking::class,
            'guest_id',    // FK on bookings pointing to guests
            'booking_id',  // FK on services pointing to bookings
        );
    }
    
    // Helper method to check if guest is authenticated
    public function isGuest()
    {
        return true;
    }
    
    // Helper methods for compatibility with User model
    public function isAdmin()
    {
        return false;
    }
    
    public function isFrontDesk()
    {
        return false;
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getTotalBookingsAttribute()
    {
        return $this->bookings()->count();
    }

    public function getTotalSpentAttribute()
    {
        return $this->bookings()
            ->join('bills', 'bookings.id', '=', 'bills.booking_id')
            ->whereRaw('bills.paid_amount >= bills.total_amount AND bills.total_amount > 0')
            ->sum('bills.total_amount');
    }

    // email verification methods
    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    public function markEmailAsVerified()
    {
        $this->email_verified_at = now();
        $this->email_verification_token = null;
        $this->save();
    }

    public function generateEmailVerificationToken()
    {
        $this->email_verification_token = bin2hex(random_bytes(32));
        $this->save();
        return $this->email_verification_token;
    }

    public function sendEmailVerificationNotification()
    {
        $token = $this->generateEmailVerificationToken();
        $verificationUrl = route('guest.verify-email', ['token' => $token]);
        
        // send verification email via brevo
        try {
            $brevoService = new \App\Services\BrevoService();
            
            $htmlContent = view('emails.guest-verify-email', [
                'guest' => $this,
                'verificationUrl' => $verificationUrl
            ])->render();
            
            $result = $brevoService->sendEmail(
                $this->email,
                $this->full_name,
                'Verify Your Email - Casa Rafael Business Inn',
                $htmlContent
            );
            
            if ($result['success']) {
                \Log::info("Email verification sent to: {$this->email}");
                return true;
            } else {
                \Log::error('Failed to send verification email via Brevo: ' . $result['error']);
                return false;
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send verification email: ' . $e->getMessage());
            return false;
        }
    }
}
