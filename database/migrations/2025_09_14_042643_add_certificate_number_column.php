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
            if (!Schema::hasColumn('training_register', 'certificate_number')) {
                $table->string('certificate_number')->nullable()->unique();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_register', function (Blueprint $table) {
            if (Schema::hasColumn('training_register', 'certificate_number')) {
                $table->dropUnique(['certificate_number']);
                $table->dropColumn('certificate_number');
            }
        });
    }
};
