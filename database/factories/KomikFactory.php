<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Komik;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Komik>
 */
class KomikFactory extends Factory
{
    protected $model = Komik::class;

    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'penulis' => fake()->name(),
            'kategori_id' => Kategori::factory(),
            'stok' => fake()->numberBetween(1, 20),
            'status' => 'available',
            'file_pdf' => null,
        ];
    }
}
