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
        if (!Schema::hasColumn('transactions', 'training_register_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->foreignUuid('training_register_id')->nullable()->constrained();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('transactions', 'training_register_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('training_register_id');
            });
        }
    }
};
