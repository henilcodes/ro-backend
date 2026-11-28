<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('reference', 20)->unique();
            $table->string('type', 30)->index();
            $table->string('status', 30)->default('new')->index();
            $table->string('name', 80);
            $table->string('email', 120)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('subject', 150)->nullable();
            $table->text('message')->nullable();
            $table->foreignUuid('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('address', 255)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('pincode', 10)->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('time_slot', 40)->nullable();
            $table->string('source_url')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['type', 'status', 'created_at']);
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email', 120)->unique();
            $table->boolean('status')->default(true);
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('enquiries');
    }
};
