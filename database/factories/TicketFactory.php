<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Data default untuk tiket baru.
     */
    public function definition(): array
    {
        return [
            'name'        => fake()->randomElement([
                'Tiket Dewasa',
                'Tiket Anak-anak',
                'Tiket Lansia',
                'Tiket Pelajar',
                'Tiket Rombongan',
            ]),
            'description' => fake()->paragraph(2),
            'price'       => fake()->randomElement([25000, 35000, 50000, 75000, 100000]),
            'stock'       => fake()->numberBetween(50, 500),
            'image'       => null, // Tidak ada gambar default dari factory
        ];
    }
}
