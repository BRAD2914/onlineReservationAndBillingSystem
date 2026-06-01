<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublicBookingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'first_name'       => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-zA-Z\s\-\.]+$/'],
            'last_name'        => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-zA-Z\s\-\.]+$/'],
            'email'            => 'required|email|max:255',
            'phone'            => ['required', 'string', 'max:20', 'regex:/^(09|\+639)\d{9}$/'],
            'room_type'        => 'required|string|max:100',
            'room_number'      => 'nullable|exists:rooms,room_number',
            'check_in'         => 'required|date|after_or_equal:today',
            'check_out'        => 'required|date|after_or_equal:check_in',
            'special_requests' => 'nullable|string|max:1000',
            'services'          => 'nullable|array',
            'services.*.id'     => 'required_with:services|exists:amenities_and_services,id',
            'services.*.qty'    => 'required_with:services|integer|min:1|max:99',
            'amenities'         => 'nullable|array',
            'amenities.*.id'    => 'required_with:amenities|exists:amenities_and_services,id',
            'amenities.*.qty'   => 'required_with:amenities|integer|min:1|max:99',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'first_name.min'      => 'First name must be at least 2 characters.',
            'first_name.regex'    => 'First name may only contain letters, spaces, hyphens, and periods.',
            'last_name.required'  => 'Last name is required.',
            'last_name.min'       => 'Last name must be at least 2 characters.',
            'last_name.regex'     => 'Last name may only contain letters, spaces, hyphens, and periods.',
            'email.required'      => 'Email address is required.',
            'email.email'         => 'Please enter a valid email address.',
            'phone.required'      => 'Phone number is required.',
            'phone.regex'         => 'Please enter a valid Philippine mobile number (e.g. 09XX XXX XXXX or +639XX XXX XXXX).',
            'room_number.required'=> 'Please select a room.',
            'room_number.exists'  => 'The selected room is not available.',
            'check_in.required'   => 'Check-in date is required.',
            'check_in.after_or_equal' => 'Check-in date cannot be in the past.',
            'check_out.required'  => 'Check-out date is required.',
            'check_out.after_or_equal' => 'Check-out date must be on or after the check-in date.',
            'special_requests.max'=> 'Special requests may not exceed 1000 characters.',
        ];
    }
}
