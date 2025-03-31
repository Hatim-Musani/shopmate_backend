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
        Schema::create('home_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('image_url',255)->nullable();
            $table->string('alt_tag',255)->nullable();
            $table->string('banner_text1',500)->nullable();
            $table->string('banner_text2',500)->nullable();
            $table->string('redirect_link',255)->nullable();
            $table->unsignedBigInteger('display_order')->nullable();
            $table->boolean('is_active')->default(1);
            $table->boolean('is_scheduled')->default(0);
            $table->dateTime('scheduled_date')->nullable();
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
        Schema::dropIfExists('home_sliders');
    }
};
