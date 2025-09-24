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
        Schema::table('training_register', function (Blueprint $table) {
            if (!Schema::hasColumn('training_register', 'is_present')) {
                $table->boolean('is_present')->default(false);
            }
            if (!Schema::hasColumn('training_register', 'attendance_time')) {
                $table->timestamp('attendance_time')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_register', function (Blueprint $table) {
            if (Schema::hasColumn('training_register', 'is_present')) {
                $table->dropColumn('is_present');
            }
            if (Schema::hasColumn('training_register', 'attendance_time')) {
                $table->dropColumn('attendance_time');
            }
        });
    }
};
