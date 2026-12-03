<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomUnavailability;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomUnavailability>
 */
class RoomUnavailabilityFactory extends Factory
{
    protected $model = RoomUnavailability::class;

    public function definition(): array
    {
        $start = now()->addDays(3)->toDateString();

        return [
            'room_id' => Room::factory(),
            'start_date' => $start,
            'end_date' => $start,
            'start_time' => null,
            'end_time' => null,
            'type' => RoomUnavailability::TYPE_MAINTENANCE,
            'reason' => 'Pemeliharaan rutin fasilitas ruangan',
            'created_by' => User::factory()->admin(),
        ];
    }
}
