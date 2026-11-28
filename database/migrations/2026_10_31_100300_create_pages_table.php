<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 120);
            $table->string('slug', 120)->unique();
            $table->string('template', 30)->default('content')->index();
            $table->longText('body')->nullable()->comment('Rich text body for content pages');
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('show_in_header')->default(false);
            $table->boolean('show_in_footer')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('page_sections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('page_id')->constrained('pages')->cascadeOnDelete();
            $table->string('key', 60)->comment('Stable identifier used by the frontend, e.g. hero');
            $table->string('type', 40);
            $table->string('eyebrow', 60)->nullable();
            $table->string('title', 120)->nullable();
            $table->string('highlight', 40)->nullable();
            $table->string('subtitle', 400)->nullable();
            $table->text('body')->nullable();
            $table->string('icon', 40)->nullable();
            $table->string('image')->nullable();
            $table->string('cta_label', 30)->nullable();
            $table->string('cta_link')->nullable();
            $table->string('secondary_cta_label', 30)->nullable();
            $table->string('secondary_cta_link')->nullable();
            $table->json('items')->nullable();
            $table->json('settings')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->unique(['page_id', 'key']);
            $table->index(['page_id', 'status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('pages');
    }
};
