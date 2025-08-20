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
            $table->foreignId('product_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_sub_category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('product_id')->nullable();
            $table->string('model')->nullable();
            $table->text('short_description')->nullable();
            $table->boolean('has_variants')->nullable();
            $table->string('thumbnail')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('unit')->nullable();
            $table->json('product_images')->nullable();
            $table->string('product_video')->nullable();
            $table->longText('long_description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('discount', 10, 2)->nullable();
            $table->json('tags')->nullable();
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
