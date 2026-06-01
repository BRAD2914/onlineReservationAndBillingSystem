<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventInquiryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'event_type' => 'required|string|max:100',
            'event_date' => 'required|date|after_or_equal:today',
            'guests'     => 'required|integer|min:1|max:1000',
            'message'    => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'event_date.after_or_equal' => 'Event date cannot be in the past.',
            'guests.min'                => 'Expected guests must be at least 1.',
            'guests.max'                => 'Expected guests cannot exceed 1000.',
        ];
    }
}
