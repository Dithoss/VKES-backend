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
        Schema::create('health_checks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('screening_id');
            
            $table->string('patient_name');
            $table->enum('gender', ['Perempuan', 'Laki-laki']);
            $table->enum('age_range', ['<35', '35-44', '45-54', '55-64', '65']); 
            $table->integer('height'); 
            $table->decimal('weight', 5, 2); 
            $table->enum('blood_pressure', ['<80', '80-85', '89-93', '94-102', '>102']);
            
            $table->date('check_date');
            $table->integer('questionnaire_score')->default(0); 
            $table->text('result')->nullable(); 
            $table->text('notes')->nullable();
            
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->foreign('screening_id')->references('id')->on('health_screenings');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_checks');
    }
};
