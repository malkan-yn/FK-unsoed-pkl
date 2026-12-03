<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'booking_code' => 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'booking_date' => now()->addDays(2)->toDateString(),
            'activity_name' => 'Kegiatan Akademik ' . fake()->words(3, true),
            'participant_count' => fake()->numberBetween(5, 25),
            'purpose' => fake()->sentence(),
            'notes' => null,
            'status' => Booking::STATUS_PENDING,
        ];
    }
}
