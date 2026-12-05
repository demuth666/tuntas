<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::MAHASISWA,
            'nim' => fake()->unique()->numerify('2201####'),
            'prodi' => fake()->randomElement([
                'Ilmu Administrasi Publik',
                'Ilmu Komunikasi',
                'Sosiologi',
                'Ilmu Pemerintahan',
                'Hubungan Internasional',
            ]),
            'phone' => fake()->phoneNumber(),
            'agency_id' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::ADMIN,
            'nim' => null,
            'prodi' => null,
            'agency_id' => null,
        ]);
    }

    public function mahasiswa(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::MAHASISWA,
            'agency_id' => null,
        ]);
    }

    public function instansi(Agency|int|null $agency = null): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::INSTANSI,
            'nim' => null,
            'prodi' => null,
            'agency_id' => $agency instanceof Agency ? $agency->id : $agency,
        ]);
    }
}
