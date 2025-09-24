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
        Schema::create('questionnaire_answers', function (Blueprint $table) {
        $table->uuid('id')->primary();
            $table->uuid('health_check_id');
            $table->uuid('questionnaire_id');
            $table->uuid('selected_option_id');
            $table->integer('points_earned')->default(0);
            $table->timestamps();
            $table->foreign('health_check_id')->references('id')->on('health_checks');
            $table->foreign('questionnaire_id')->references('id')->on('questionnaires');
            $table->foreign('selected_option_id')->references('id')->on('questionnaire_options');
            $table->unique(['health_check_id', 'questionnaire_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questionnaire_answers');
    }
};
