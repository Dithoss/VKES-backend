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
        Schema::create('training_register', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained('users');
            $table->foreignUuid('training_id')->nullable()->constrained('trainings');
            $table->string('name');
            $table->string('email');
            $table->string('institute')->nullable();
            $table->string('phone')->nullable();
            $table->enum('position', ['Mahasiswa', 'Dosen', 'Umum'])->nullable();
            $table->string('status')->default('pending');
            $table->date('payment_date')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_register');
    }
};
