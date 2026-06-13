<?php

namespace Database\Factories;

use App\Models\BukuPegangan;
use App\Models\Mapel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BukuPegangan>
 */
class BukuPeganganFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => $this->faker->sentence(3),
            'pengarang' => $this->faker->name(),
            'penerbit' => $this->faker->company(),
            'tahun_terbit' => $this->faker->year(),
            'isbn' => $this->faker->optional()->isbn13(),
            'mapel_id' => Mapel::factory(),
            'jenis' => $this->faker->randomElement(['Guru', 'Siswa']),
            'jumlah' => $this->faker->numberBetween(1, 50),
        ];
    }

    public function untukGuru(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => 'Guru',
        ]);
    }

    public function untukSiswa(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => 'Siswa',
        ]);
    }
}
