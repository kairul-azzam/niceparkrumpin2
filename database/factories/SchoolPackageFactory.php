<?php

namespace Database\Factories;

use App\Models\SchoolPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolPackage>
 */
class SchoolPackageFactory extends Factory
{
    /**
     * Data default untuk paket sekolah baru.
     */
    public function definition(): array
    {
        return [
            'name'                 => fake()->randomElement([
                'Paket Edukasi Alam',
                'Paket Petualangan Hijau',
                'Paket Outbound Pelajar',
                'Paket Studi Lingkungan',
            ]),
            'description'          => fake()->paragraph(3),
            'price_per_person'     => fake()->randomElement([45000, 60000, 75000, 85000]),
            'minimum_participants' => fake()->randomElement([20, 30, 40, 50]),
            'image'                => null,
        ];
    }
}
