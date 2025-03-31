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
        Schema::create('user_sms_logs', function (Blueprint $table) {
            $table->id();
            $table->string('mobile_no',20);
            $table->string('otp',10);
            $table->string('status');
            $table->text('sms_url');
            $table->text('sms_body');
            $table->boolean('is_used')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_sms_logs');
    }
};
