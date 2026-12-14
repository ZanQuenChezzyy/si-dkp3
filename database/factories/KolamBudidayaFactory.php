<?php

namespace Database\Factories;

use App\Models\Kelompok;
use App\Models\KolamBudidaya;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KolamBudidaya>
 */
class KolamBudidayaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kelompok_id' => Kelompok::query()->inRandomOrder()->value('id'),
            'nama_kolam' => 'Kolam '.fake()->randomElement(['Terpal', 'Beton', 'Tanah', 'Bioflok']).' '.fake()->numberBetween(1, 10),
            'luas_kolam' => fake()->randomFloat(2, 12, 500),
            'komoditas_budidaya' => fake()->randomElement(['Ikan Nila', 'Ikan Lele', 'Ikan Patin', 'Udang Vaname', 'Ikan Bandeng']),
            'rata_rata_produksi_per_bulan' => fake()->randomFloat(2, 50, 1500),
        ];
    }
}
