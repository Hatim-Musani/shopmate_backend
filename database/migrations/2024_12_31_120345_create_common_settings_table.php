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
        Schema::create('common_settings', function (Blueprint $table) {
            $table->id();
            $table->string('sms_url');
            $table->string('sms_sender_id');
            $table->string('sms_api_key');
            $table->string('sms_client_id');
            $table->unsignedBigInteger('delivery_charges');
            $table->decimal('gst_per',9,2);
            $table->boolean('is_shipping_auto_approve')->default(1);
            $table->json('pickup_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('common_settings');
    }
};
