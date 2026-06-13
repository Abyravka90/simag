<?php

namespace Database\Factories;

use App\Models\Agenda;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agenda>
 */
class AgendaFactory extends Factory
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
            'tanggal' => $this->faker->date(),
            'jam_ke' => (string) $this->faker->numberBetween(1, 10),
            'kelas_id' => Kelas::factory(),
            'mapel_id' => Mapel::factory(),
            'materi_pokok' => $this->faker->sentence(),
            'kegiatan_pembelajaran' => $this->faker->paragraph(),
            'keterangan' => $this->faker->optional()->sentence(),
            'status_validasi' => 'Menunggu',
            'catatan_kepsek' => null,
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_validasi' => 'Disetujui',
            'catatan_kepsek' => $this->faker->optional()->sentence(),
        ]);
    }

    public function ditolak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_validasi' => 'Ditolak',
            'catatan_kepsek' => $this->faker->sentence(),
        ]);
    }
}
