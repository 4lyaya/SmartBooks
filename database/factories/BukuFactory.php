<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => $this->faker->sentence(4),
            'pengarang' => $this->faker->name,
            'cover' => '',
            'tahun_terbit' => $this->faker->year,
            'kategori_id' => Kategori::inRandomOrder()->first()?->id ?? 1,
            'penerbit_id' => Penerbit::inRandomOrder()->first()?->id ?? 1,
        ];
    }
}
