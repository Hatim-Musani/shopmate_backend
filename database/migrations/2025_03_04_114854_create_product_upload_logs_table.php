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
        Schema::create('product_upload_logs', function (Blueprint $table) {
            $table->id();
            $table->string('file_name')->nullable();
            $table->enum('type',['stock','images'])->nullable();
            $table->string('error_file_name')->nullable();
            $table->json('errors')->nullable();
            $table->enum('status',['pending','in process','success','failed'])->default('pending');
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_upload_logs');
    }
};
