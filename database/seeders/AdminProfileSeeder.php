<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AdminProfile;
use app\Models\User;

class AdminProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::role('Admin')->first();

        if ($user) {
            AdminProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'title' => 'Administrator',
                    'image' => 'default.png',
                ]
            );
        }
    }
}
