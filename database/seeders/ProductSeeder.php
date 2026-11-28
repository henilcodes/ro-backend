<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\Concerns\SeedsMedia;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use SeedsMedia;

    public function run(): void
    {
        $data = require __DIR__ . '/data/products.php';

        $categories = collect($data['categories'])->mapWithKeys(function (array $c, int $i) {
            $category = Category::withTrashed()->updateOrCreate(
                ['slug' => hcGetSlug($c['name'])],
                ['name' => $c['name'], 'icon' => $c['icon'], 'status' => true, 'sort_order' => $i + 1, 'deleted_at' => null]
            );

            return [$c['name'] => $category->id];
        });

        $featured = 0;
        foreach ($data['products'] as $i => $p) {
            $categoryName = $p['category'];
            unset($p['category']);

            // Matches the old homepage: first 8 in-stock models are featured.
            $isFeatured = $p['in_stock'] && $featured < 8;
            $featured += $isFeatured ? 1 : 0;

            $product = Product::withTrashed()->updateOrCreate(['sku' => $p['sku']], [
                ...$p,
                'slug' => hcGetSlug($p['name']),
                'images' => array_map(fn ($url) => $this->media($url, 'products'), $p['images']),
                'cost_price' => round($p['selling_price'] * 0.6),
                'unit' => 'pcs',
                'unit_value' => 1,
                'status' => true,
                'is_featured' => $isFeatured,
                'sort_order' => $i + 1,
                'deleted_at' => null,
            ]);

            $product->categories()->sync([$categories[$categoryName]]);
        }

        $this->command?->info('  ' . count($data['products']) . ' products, ' . $categories->count() . ' categories');
    }
}
