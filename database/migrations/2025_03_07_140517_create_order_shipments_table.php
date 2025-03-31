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
        Schema::create('order_shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_header_id')->references('id')->on('order_header');
            $table->string('airwaybill_no')->nullable();
            $table->string('courier')->nullable();
            $table->string('courier_alias')->nullable();
            $table->string('dispatch_label')->nullable();
            $table->string('routing_code')->nullable();
            $table->boolean('auto_approve')->nullable();
            $table->string('latest_status')->nullable();
            $table->date('exp_delivery')->nullable();
            $table->boolean('is_pickup_cancel')->default(0);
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
        Schema::dropIfExists('order_shipments');
    }
};
