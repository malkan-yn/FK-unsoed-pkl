<?php

namespace Database\Factories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Building>
 */
class BuildingFactory extends Factory
{
    protected $model = Building::class;

    public function definition(): array
    {
        $code = strtoupper(fake()->unique()->lexify('GD-???'));

        return [
            'name' => 'Gedung ' . fake()->words(2, true),
            'code' => $code,
            'description' => fake()->sentence(),
            'address' => 'Kompleks Kampus FK UNSOED, Purwokerto',
            'floors' => fake()->numberBetween(1, 4),
            'is_active' => true,
        ];
    }
}
