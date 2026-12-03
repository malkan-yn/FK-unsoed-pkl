<?php

namespace App\Http\Requests;

use App\Models\TimeSlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class TimeSlotRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $start = $this->input('start_time') . ':00';
                $end = $this->input('end_time') . ':00';
                $ignoreId = $this->route('time_slot')?->id;

                $overlapping = TimeSlot::query()
                    ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                    ->where('start_time', '<', $end)
                    ->where('end_time', '>', $start)
                    ->first();

                if ($overlapping) {
                    $validator->errors()->add(
                        'start_time',
                        "Rentang waktu bertabrakan dengan {$overlapping->name} ({$overlapping->formattedRange()})."
                    );
                }
            },
        ];
    }
}
