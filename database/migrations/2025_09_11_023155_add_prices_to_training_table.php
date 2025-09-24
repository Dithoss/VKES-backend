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
        if (Schema::hasTable('trainings')) {
            Schema::table('trainings', function (Blueprint $table) {
                if (!Schema::hasColumn('trainings', 'photo')) {
                    $table->string('photo')->nullable()->after('certificate_template');
                }
                if (!Schema::hasColumn('trainings', 'price_dosen')) {
                    $table->double('price_dosen')->nullable()->after('end_date');
                }
                if (!Schema::hasColumn('trainings', 'price_mahasiswa')) {
                    $table->double('price_mahasiswa')->nullable()->after('price_dosen');
                }
                if (!Schema::hasColumn('trainings', 'price_umum')) {
                    $table->double('price_umum')->nullable()->after('price_mahasiswa');
                }
                if (!Schema::hasColumn('trainings', 'execution_start_time')) {
                    $table->time('execution_start_time')->nullable()->after('price_umum');
                }
                if (!Schema::hasColumn('trainings', 'execution_end_time')) {
                    $table->time('execution_end_time')->nullable()->after('execution_start_time');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('trainings')) {
            Schema::table('trainings', function (Blueprint $table) {
                $columns = [
                    'photo',
                    'price_dosen',
                    'price_mahasiswa',
                    'price_umum',
                    'execution_start_time',
                    'execution_end_time',
                ];

                foreach ($columns as $col) {
                    if (Schema::hasColumn('trainings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
