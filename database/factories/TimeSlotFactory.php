<?php

namespace Database\Factories;

use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TimeSlot>
 */
class TimeSlotFactory extends Factory
{
    protected $model = TimeSlot::class;

    public function definition(): array
    {
        static $hour = 7;
        $start = sprintf('%02d:00:00', $hour);
        $end = sprintf('%02d:00:00', min($hour + 2, 22));
        $order = $hour;
        $hour = ($hour >= 17) ? 7 : $hour + 2;

        return [
            'name' => 'Slot ' . $order,
            'start_time' => $start,
            'end_time' => $end,
            'is_active' => true,
            'sort_order' => $order,
        ];
    }
}
