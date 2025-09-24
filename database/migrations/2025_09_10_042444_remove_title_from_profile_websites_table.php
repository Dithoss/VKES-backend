<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('profile_websites')) {
            Schema::table('profile_websites', function (Blueprint $table) {
                if (Schema::hasColumn('profile_websites', 'title')) {
                    $table->dropColumn('title');
                }
                if (Schema::hasColumn('profile_websites', 'slug')) {
                    $table->dropColumn('slug');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 
    }
};
