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
        Schema::create('discount_coupons', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('code')->nullable();
            $table->boolean('is_limited_time')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedBigInteger('min_amount')->default(0);
            $table->enum('coupon_type', ['price', 'percentage'])->nullable();
            $table->unsignedBigInteger('discount')->nullable();
            $table->unsignedBigInteger('total_coupons')->nullable();
            $table->boolean('is_public')->default(1);
            $table->boolean('is_active')->default(1);
            $table->unsignedBigInteger('display_order')->default(0);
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
        Schema::dropIfExists('discount_coupons');
    }
};
