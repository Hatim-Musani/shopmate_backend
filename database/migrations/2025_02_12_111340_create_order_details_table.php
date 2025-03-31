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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_header_id')->references('id')->on('order_header');
            $table->foreignId('product_id')->references('id')->on('products');
            $table->foreignId('product_attribute_id')->references('id')->on('product_attributes');
            $table->unsignedBigInteger('quantity')->nullable();
            $table->decimal('price',9,2)->nullable();
            $table->decimal('taxable_price',9,2)->default(0);
            $table->decimal('sub_total',9,2)->nullable();
            $table->decimal('discount',9,2)->default(0);
            $table->decimal('discounted_price',9,2)->nullable()->default(0);
            $table->decimal('total_discount',9,2)->nullable()->default(0);
            $table->decimal('cgst_per',9,2)->nullable();
            $table->decimal('cgst_amount',9,2)->nullable();
            $table->decimal('sgst_per',9,2)->nullable();
            $table->decimal('sgst_amount',9,2)->nullable();
            $table->decimal('igst_per',9,2)->nullable();
            $table->decimal('igst_amount',9,2)->nullable();
            $table->decimal('grand_total',9,2)->nullable();
            $table->enum('status',['ordered', 'refunded', 'delivered','cancelled'])->default('ordered');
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
        Schema::dropIfExists('order_details');
    }
};
