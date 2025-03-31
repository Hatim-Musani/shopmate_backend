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
        Schema::create('transaction_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users');
            $table->string('reference_number')->nullable();
            $table->string('razorpay_order_id')->nullable();
            $table->json('request_json')->nullable();
            $table->string('order_header_id')->nullable();
            $table->string('payment_id')->nullable();
            $table->string('razorpay_signature')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_datetime')->nullable();
            $table->string('payment_amount')->nullable();
            $table->json('response_json')->nullable();
            $table->string('payment_status')->nullable();
            $table->boolean('is_updated')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_log');
    }
};
