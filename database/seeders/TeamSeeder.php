<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama kalau ada
        Team::truncate();

        // Buat executive/pimpinan (5 orang)
        Team::factory()->executive()->count(5)->create();

        // Buat manager (8 orang)
        Team::factory()->manager()->count(8)->create();

        // Buat staff (15 orang)
        Team::factory()->staff()->count(15)->create();

        // Buat beberapa dengan gambar dummy (10 orang)
        Team::factory()->withImage()->count(10)->create();

        // Buat data yang sudah di soft delete untuk testing (3 orang)
        Team::factory()->deleted()->count(3)->create();

        // Atau kalau mau yang lebih spesifik, bisa manual seperti ini:
        $specificTeams = [
            [
                'name' => 'Budi Santoso',
                'position' => 'CEO',
                'images' => null,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'position' => 'Direktur Operasional',
                'images' => null,
            ],
            [
                'name' => 'Ahmad Wijaya',
                'position' => 'Manager IT',
                'images' => null,
            ],
        ];

        foreach ($specificTeams as $teamData) {
            Team::create($teamData);
        }

        $this->command->info('✅ Team seeder berhasil dijalankan! Total: ' . Team::count() . ' records');
    }
}