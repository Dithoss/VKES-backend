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
                if (!Schema::hasColumn('profile_websites', 'about')) {
                    $table->text('about')->nullable();
                }
                if (!Schema::hasColumn('profile_websites', 'visi')) {
                    $table->text('visi')->nullable();
                }
                if (!Schema::hasColumn('profile_websites', 'misi')) {
                    $table->text('misi')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('profile_websites')) {
            Schema::table('profile_websites', function (Blueprint $table) {
                if (Schema::hasColumn('profile_websites', 'about')) {
                    $table->dropColumn('about');
                }
                if (Schema::hasColumn('profile_websites', 'visi')) {
                    $table->dropColumn('visi');
                }
                if (Schema::hasColumn('profile_websites', 'misi')) {
                    $table->dropColumn('misi');
                }
            });
        }
    }
};
