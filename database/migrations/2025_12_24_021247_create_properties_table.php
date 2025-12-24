<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->enum('type', ['house', 'apartment', 'villa', 'townhouse', 'land']);
            $table->enum('status', ['available', 'booked', 'sold'])->default('available');
            $table->decimal('price', 15, 2);
            $table->string('location');
            $table->string('address');
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(0);
            $table->integer('land_size')->nullable();
            $table->integer('building_size')->nullable();
            $table->string('main_image')->nullable();
            $table->json('facilities')->nullable();
            $table->boolean('is_featured')->default(false); // Pastikan baris ini ada!
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
