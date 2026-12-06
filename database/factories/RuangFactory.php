<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class RuangFactory extends Factory
{
    /**
     * "Cetakan" satu data ruang palsu.
     */
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),
            'nama_ruang' => fake()->randomElement(['Ruang Kelas', 'Ruang Diskusi', 'Ruang Seminar', 'Laboratorium']) . ' ' . fake()->numberBetween(101, 510),
            'lokasi' => 'Gedung ' . fake()->randomElement(['A', 'B', 'C', 'D']) . ' Lantai ' . fake()->numberBetween(1, 5),
            'kapasitas' => fake()->numberBetween(20, 120),
            'fasilitas' => fake()->randomElement(['AC, Proyektor', 'AC, Proyektor, Sound System', 'Kipas, Papan Tulis', 'AC, Smart TV, Wi-Fi']),
            'sisa_sesi' => fake()->numberBetween(0, 5),
            'foto' => 'course/' . fake()->numberBetween(1, 6) . '.png',
        ];
    }
}