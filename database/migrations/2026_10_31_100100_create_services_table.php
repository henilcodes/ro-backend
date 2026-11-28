<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('short_description', 255);
            $table->text('description')->nullable();
            $table->string('icon', 40)->nullable();
            $table->string('image')->nullable();
            $table->string('price_label', 60)->nullable();
            $table->string('duration', 60)->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_bookable')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
