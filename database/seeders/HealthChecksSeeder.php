<?php

namespace Database\Seeders;

use App\Models\HealthCheck;
use App\Models\HealthScreening;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class HealthChecksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $screenings = HealthScreening::where('created_at', '>=', now()->subMinutes(30))->get();
        foreach($screenings as $screening){
            $count = rand(5,12);
            $names = [];

            for($i = 0 ; $i <$count; $i++){
                $patientname = fake()->name();
                HealthCheck::create([
                    'id' =>Str::uuid(),
                    'screening_id' =>$screening->id,
                    'check_date' =>Carbon::now()->subDays(rand(0,30))->format('Y-m-d'),
                    'result' => fake()->sentence(6),
                    'patient_name' => $patientname
                ]);
                $names[] = $patientname;
            }
             $uniquePatients = HealthCheck::where('screening_id', $screening->id)
                ->distinct()
                ->count('patient_name');

            $screening->update([
                'jumlah_orang' => $uniquePatients
            ]);
        }
    }
}
