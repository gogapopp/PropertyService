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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->enum('property_type', ['apartment', 'house', 'land'])->nullable();
            $table->enum('deal_type', ['sale', 'rent'])->nullable();

            $table->unsignedBigInteger('price')->nullable();
            $table->enum('currency', ['RUB', 'USD', 'EUR', 'KZT', 'TRY', 'CNY', 'AED'])->nullable();

            $table->unsignedInteger('area')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->json('watermarked_images')->nullable();
            $table->json('original_images')->nullable();
            $table->string('watermark_path')->nullable();
            $table->enum('watermark_position', ['top-left', 'top', 'top-right', 'center-left', 'center', 'center-right', 'bottom-left', 'bottom','bottom-right'])->default('center');

            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
