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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code',50)->nullable();
            $table->string('name');
            $table->string('slug');
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->longText('product_details')->nullable();
            $table->decimal('length',9,2)->nullable();
            $table->decimal('width',9,2)->nullable();
            $table->decimal('height',9,2)->nullable();
            $table->decimal('weight',9,2);
            $table->enum('weight_mou', ['GMS', 'KGS']);
            $table->boolean('is_active')->default(1);
            $table->boolean('is_feature')->default(1);
            $table->boolean('is_new')->default(1);
            $table->boolean('is_warranty')->default(0);
            $table->unsignedBigInteger('display_order')->nullable();
            $table->decimal('default_price',9,2);
            $table->unsignedBigInteger('gst_per')->nullable();
            $table->string('hsncode',50)->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->longText('meta_description')->nullable();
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
        Schema::dropIfExists('products');
    }
};
