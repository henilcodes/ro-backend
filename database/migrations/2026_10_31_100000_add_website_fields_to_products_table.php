<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('short_description', 255)->nullable()->after('sku');
            $table->decimal('mrp', 10, 2)->nullable()->after('selling_price')->comment('Original / list price, used to show discount');
            $table->string('capacity', 30)->nullable()->after('unit_value');
            $table->json('technologies')->nullable()->after('capacity');
            $table->json('features')->nullable()->after('technologies');
            $table->json('specifications')->nullable()->after('features');
            $table->string('warranty', 50)->nullable()->after('specifications');
            $table->boolean('installation_included')->default(true)->after('warranty');
            $table->boolean('in_stock')->default(true)->after('installation_included');
            $table->decimal('rating', 2, 1)->default(0)->after('in_stock');
            $table->unsignedInteger('review_count')->default(0)->after('rating');
            $table->boolean('is_featured')->default(false)->after('review_count');
            $table->unsignedInteger('sort_order')->default(0)->after('is_featured');
            $table->string('meta_title', 70)->nullable()->after('sort_order');
            $table->string('meta_description', 170)->nullable()->after('meta_title');

            $table->index(['status', 'is_featured']);
            $table->index('sort_order');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('icon', 40)->nullable()->after('slug');
            $table->unsignedInteger('sort_order')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['status', 'is_featured']);
            $table->dropIndex(['sort_order']);
            $table->dropColumn([
                'short_description', 'mrp', 'capacity', 'technologies', 'features', 'specifications',
                'warranty', 'installation_included', 'in_stock', 'rating', 'review_count', 'is_featured',
                'sort_order', 'meta_title', 'meta_description',
            ]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['icon', 'sort_order']);
        });
    }
};
