<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\ProgramBantuan;
use App\Models\TujuanPembelajaran;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramBantuan>
 */
class ProgramBantuanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'jenis' => $this->faker->randomElement(['Pengayaan', 'Remedial']),
            'mapel_id' => Mapel::factory(),
            'kelas_id' => Kelas::factory(),
            'tp_id' => TujuanPembelajaran::factory(),
            'bentuk_kegiatan' => $this->faker->paragraph(),
            'waktu_pelaksanaan' => $this->faker->date(),
            'status' => 'Draft',
            'catatan' => null,
        ];
    }

    public function pengayaan(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => 'Pengayaan',
        ]);
    }

    public function remedial(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => 'Remedial',
        ]);
    }

    public function diajukan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'Diajukan',
        ]);
    }

    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'Disetujui',
            'catatan' => $this->faker->optional()->sentence(),
        ]);
    }

    public function ditolak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'Ditolak',
            'catatan' => $this->faker->sentence(),
        ]);
    }
}
