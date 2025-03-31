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
        Schema::create('order_refunds', function (Blueprint $table) {
            $table->id();
            $table->string('razorpay_refund_id')->nullable();
            $table->string('razorpay_payment_id')->nullable();
            $table->foreignId('order_header_id')->references('id')->on('order_header');
            $table->foreignId('order_details_id')->references('id')->on('order_details');
            $table->decimal('amount',9,2)->nullable();
            $table->json('response_json')->nullable();
            $table->string('remarks')->nullable();
            $table->enum('status',['pending','processed','failed'])->default('pending');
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
        Schema::dropIfExists('order_refunds');
    }
};
