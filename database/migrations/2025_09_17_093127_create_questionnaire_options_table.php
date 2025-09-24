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
        Schema::create('questionnaire_options', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('questionnaire_id');
            $table->string('option_text');
            $table->integer('points')->default(0);
            $table->integer('order_number')->default(1);
            $table->timestamps();
            $table->foreign('questionnaire_id')->references('id')->on('questionnaires');
            $table->index(['questionnaire_id', 'order_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questionnaire_options');
    }
};
