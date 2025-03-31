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
        Schema::create('company_details', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number',255)->nullable();
            $table->string('email',255)->nullable();
            $table->text('address')->nullable();
            $table->text('map_address')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->string('facebook_link',500)->nullable();
            $table->string('twitter_link',500)->nullable();
            $table->string('linkedin_link',500)->nullable();
            $table->string('youtube_link',500)->nullable();
            $table->string('instagram_link',500)->nullable();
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
        Schema::dropIfExists('company_details');
    }
};
