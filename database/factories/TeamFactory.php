<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    protected $model = Team::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $positions = [
            'CEO',
            'CTO',
            'Direktur Utama',
            'Direktur Operasional',
            'Direktur Keuangan',
            'Manager Marketing',
            'Manager HRD',
            'Manager IT',
            'Manager Produksi',
            'Manager Kualitas',
            'Supervisor',
            'Team Leader',
            'Staff Marketing',
            'Staff IT',
            'Staff Accounting',
            'Staff Admin',
            'Staff Produksi',
            'Koordinator Lapangan',
            'Asisten Manager',
            'Kepala Divisi'
        ];

        return [
            'name' => $this->faker->name(),
            'position' => $this->faker->randomElement($positions),
            'images' => null, // Atau bisa pakai $this->faker->imageUrl(400, 400, 'people') untuk URL dummy
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => now(),
        ];
    }

    /**
     * State untuk CEO/Direktur
     */
    public function executive(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => $this->faker->randomElement([
                'CEO',
                'CTO', 
                'Direktur Utama',
                'Direktur Operasional',
                'Direktur Keuangan'
            ]),
        ]);
    }

    /**
     * State untuk Manager
     */
    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => $this->faker->randomElement([
                'Manager Marketing',
                'Manager HRD',
                'Manager IT',
                'Manager Produksi',
                'Manager Kualitas'
            ]),
        ]);
    }

    /**
     * State untuk Staff
     */
    public function staff(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => $this->faker->randomElement([
                'Staff Marketing',
                'Staff IT',
                'Staff Accounting',
                'Staff Admin',
                'Staff Produksi'
            ]),
        ]);
    }

    /**
     * State dengan gambar dummy
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'images' => 'teams/dummy-' . $this->faker->uuid() . '.jpg',
        ]);
    }

    /**
     * State untuk data yang sudah di-soft delete
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }
}