<?php

namespace Database\Seeders;

use App\Models\Training;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TrainingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Training::factory()->count(10)->create();

        Training::create([
            'name' => 'Workshop kesehatan',
            'start_date' => now(),
            'end_date' => now()->addDays(7),
            'description' => 'Pelatihan gaya hidup sehat',
            'certificate_template' => 'default_template.pdf',
        ]);
    }
}
