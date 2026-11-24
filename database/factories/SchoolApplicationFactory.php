<?php

namespace Database\Factories;

use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolApplication>
 */
class SchoolApplicationFactory extends Factory
{
    /**
     * Data default untuk pengajuan sekolah baru.
     */
    public function definition(): array
    {
        return [
            'user_id'            => User::factory()->customer(),
            'school_package_id'  => SchoolPackage::factory(),
            'school_name'        => fake()->company() . ' School',
            'responsible_person' => fake()->name(),
            'visit_date'         => fake()->dateTimeBetween('+1 days', '+3 months')->format('Y-m-d'),
            'participant_count'  => fake()->numberBetween(30, 150),
            'status'             => SchoolApplication::STATUS_PENDING,
            'rejection_reason'   => null,
        ];
    }

    /**
     * State untuk pengajuan yang sudah disetujui.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'           => SchoolApplication::STATUS_APPROVED,
            'rejection_reason' => null,
        ]);
    }

    /**
     * State untuk pengajuan yang ditolak (dengan alasan).
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'           => SchoolApplication::STATUS_REJECTED,
            'rejection_reason' => fake()->sentence(),
        ]);
    }

    /**
     * State untuk pengajuan yang sudah lunas.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'           => SchoolApplication::STATUS_PAID,
            'rejection_reason' => null,
        ]);
    }
}
