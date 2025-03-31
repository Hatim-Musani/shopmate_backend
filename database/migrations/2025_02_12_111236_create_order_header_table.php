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
        Schema::create('order_header', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users');
            $table->string('order_no',20)->nullable();
            $table->decimal('sub_total',9,2)->nullable();
            $table->decimal('tax_amount',9,2)->nullable();
            $table->unsignedBigInteger('delivery_charge')->nullable();
            $table->string('coupon_code')->nullable();
            $table->decimal('discount_amount',9,2)->nullable();
            $table->decimal('grand_total',9,2)->nullable();
            $table->enum('payment_type', ['cod', 'online']);
            $table->unsignedBigInteger('billing_id')->nullable();
            $table->unsignedBigInteger('shipping_id')->nullable();
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->string('status')->references('status_code')->on('order_status');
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
        Schema::dropIfExists('order_header');
    }
};
