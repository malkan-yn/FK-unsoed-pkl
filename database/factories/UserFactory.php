<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'identity_number' => fake()->unique()->numerify('1990########'),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => User::ROLE_MAHASISWA,
            'unit' => 'Program Studi Pendidikan Dokter',
            'phone' => fake()->numerify('08##########'),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ADMIN,
            'unit' => 'Subbagian Umum & Akademik FK UNSOED',
        ]);
    }

    public function dosenStaff(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_DOSEN_STAFF,
            'unit' => 'Departemen Kedokteran Klinik',
        ]);
    }

    public function mahasiswa(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_MAHASISWA,
            'unit' => 'BEM / Himpunan Mahasiswa FK UNSOED',
        ]);
    }
}
