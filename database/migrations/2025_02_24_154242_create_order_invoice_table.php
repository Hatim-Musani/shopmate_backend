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
        Schema::create('order_invoice', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_header_id')->references('id')->on('order_header');
            $table->string('invoice_no',20)->nullable();
            $table->date('invoice_date',20)->nullable();
            $table->string('invoice_url')->nullable();
            $table->enum('payment_mode',['cash','online'])->default('online');
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->enum('status',['paid','pending','cancelled'])->default('pending');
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
        Schema::dropIfExists('order_invoice');
    }
};
