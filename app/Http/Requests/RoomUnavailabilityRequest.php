<?php

namespace App\Http\Requests;

use App\Models\RoomUnavailability;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RoomUnavailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'type' => ['required', Rule::in(array_keys(RoomUnavailability::TYPES))],
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $startTime = $this->input('start_time');
                $endTime = $this->input('end_time');

                if (($startTime && ! $endTime) || (! $startTime && $endTime)) {
                    $validator->errors()->add('start_time', 'Jam mulai dan jam selesai harus diisi keduanya, atau kosongkan keduanya untuk pemblokiran seharian.');
                } elseif ($startTime && $endTime && $endTime <= $startTime) {
                    $validator->errors()->add('end_time', 'Jam selesai harus lebih besar daripada jam mulai.');
                }
            },
        ];
    }
}
