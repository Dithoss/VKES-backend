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
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('merchant_ref')->unique();
            $table->string('payment_method')->nullable();
            $table->string('payment_name')->nullable();
            $table->string('pay_code')->nullable();
            $table->string('checkout_url')->nullable();

            $table->double('amount');
            $table->double('fee_merchant')->nullable();
            $table->double('fee_customer')->nullable();
            $table->double('total_fee')->nullable();
            $table->double('amount_received')->nullable();

            $table->string('status');
            $table->foreignUuid('user_id')->constrained();
            $table->foreignUuid('training_id')->nullable()->constrained();

            $table->string('qr_string')->nullable();
            $table->string('qr_url')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
