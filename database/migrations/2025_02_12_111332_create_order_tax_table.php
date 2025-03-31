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
        Schema::create('order_tax', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_header_id')->references('id')->on('order_header');
            $table->enum('gst_type', ['CGST','SGST','IGST'])->nullable();
            $table->decimal('gst_per',9,2)->nullable();
            $table->decimal('gst_amount',9,2)->nullable();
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
        Schema::dropIfExists('order_tax');
    }
};
