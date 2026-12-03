<?php

namespace Database\Factories;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'building_id' => Building::factory(),
            'code' => strtoupper(fake()->unique()->bothify('R-###??')),
            'name' => 'Ruang ' . fake()->words(2, true),
            'floor' => 'Lantai ' . fake()->numberBetween(1, 3),
            'capacity' => fake()->randomElement([20, 30, 40, 60, 100, 150]),
            'room_type' => fake()->randomElement(array_keys(Room::ROOM_TYPES)),
            'description' => fake()->sentence(),
            'image' => null,
            'status' => Room::STATUS_ACTIVE,
        ];
    }
}
