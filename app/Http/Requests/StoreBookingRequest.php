<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Booking::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'booking_date' => ['required', 'date'],
            'time_slot_ids' => ['required', 'array', 'min:1'],
            'time_slot_ids.*' => ['integer', 'distinct', 'exists:time_slots,id'],
            'activity_name' => ['required', 'string', 'min:3', 'max:255'],
            'participant_count' => ['required', 'integer', 'min:1', 'max:5000'],
            'purpose' => ['required', 'string', 'min:5', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
