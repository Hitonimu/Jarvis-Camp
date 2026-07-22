<?php

namespace Database\Factories;

use App\Models\Anggota;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnggotaFactory extends Factory
{
    protected $model = Anggota::class;

    public function definition(): array
    {
        $faker = fake('id_ID');

        return [
            'nama' => $faker->name(),
            'no_hp' => $faker->numerify('08##########'),
            'alamat' => $faker->streetAddress().', '.$faker->city().', Indonesia',
            'tanggal_daftar' => $faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
        ];
    }
}
