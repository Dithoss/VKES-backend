<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 50 mixed news
        News::factory(50)->create();

        // Create 20 published technology news
        News::factory(20)
            ->published()
            ->technology()
            ->withImage()
            ->create();

        // Create 15 draft business news
        News::factory(15)
            ->draft()
            ->business()
            ->longArticle()
            ->create();

        // Create 10 breaking sports news
        News::factory(10)
            ->breaking()
            ->sports()
            ->recent()
            ->withImage()
            ->create();

        // Create 5 old published news
        News::factory(5)
            ->published()
            ->old()
            ->shortArticle()
            ->create();

        // Create some specific test data
        News::factory()->create([
            'title' => 'Test News for Development',
            'description' => 'This is a test news article for development purposes.',
            'published' => true,
        ]);

        News::factory()->create([
            'title' => 'Draft Test Article',
            'description' => 'This is a draft article for testing.',
            'published' => false,
        ]);

        $this->command->info('✅ News seeder berhasil dijalankan! Total: ' . News::count() . ' records');
    }
}
