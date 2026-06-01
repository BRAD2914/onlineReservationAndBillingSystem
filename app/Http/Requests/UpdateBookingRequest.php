<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'guest_name'  => 'required|string|max:255',
            'guest_id'    => 'nullable|exists:guests,id',
            'room_number' => 'required|string|max:50',
            'check_in'    => 'required|date',
            'check_out'   => 'required|date|after_or_equal:check_in',
            'status'      => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'room_rate'   => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
            'booking_source' => 'nullable|in:walk_in,ota,online',
        ];
    }
}
