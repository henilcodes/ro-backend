<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalogs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 120);
            $table->string('slug', 140)->unique();
            $table->string('type', 30)->default('catalog')->index();
            $table->string('description', 500)->nullable();
            $table->string('file');
            $table->string('file_name')->nullable()->comment('Original upload name');
            $table->unsignedBigInteger('file_size')->nullable()->comment('Bytes');
            $table->string('mime_type', 100)->nullable();
            $table->string('cover_image')->nullable();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->unsignedInteger('download_count')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalogs');
    }
};
