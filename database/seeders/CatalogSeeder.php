<?php

namespace Database\Seeders;

use App\Enums\CatalogType;
use App\Models\Catalog;
use App\Models\Product;
use App\Support\SimplePdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Generates a sample PDF brochure per product plus one full catalog, so the
 * "Download Brochure" buttons work immediately. Replace them with designed PDFs
 * from Website → Catalogs & Downloads.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk(Catalog::DISK);
        $site = hcSetting('site_name', 'PureTech');
        $whatsapp = hcSetting('whatsapp_display');
        $products = Product::query()->published()->ordered()->with('categories')->get();

        foreach ($products as $product) {
            $path = "catalogs/{$product->slug}-brochure.pdf";
            $disk->put($path, $this->brochure($product, $site, $whatsapp)->render());

            Catalog::withTrashed()->updateOrCreate(['slug' => "{$product->slug}-brochure"], [
                'title' => "{$product->name} Brochure",
                'type' => CatalogType::BROCHURE,
                'description' => $product->short_description,
                'file' => $path,
                'file_name' => basename($path),
                'product_id' => $product->id,
                'status' => true,
                'sort_order' => 100 + $product->sort_order,
                'deleted_at' => null,
            ]);
        }

        $pdf = (new SimplePdf)->heading("{$site} Product Catalog " . now()->year)
            ->text('RO, UV, UF and alkaline water purifiers with free installation and warranty.')->spacer();
        foreach ($products as $product) {
            $pdf->subheading($product->name)
                ->text(collect([$product->categories->first()?->name, $product->capacity, implode(' + ', $product->technologies ?? []), $product->warranty ? "{$product->warranty} warranty" : null])->filter()->join('  |  '))
                ->text($product->short_description)->spacer(6);
        }
        $pdf->spacer()->subheading("Book on WhatsApp: {$whatsapp}");

        $disk->put('catalogs/full-product-catalog.pdf', $pdf->render());

        Catalog::withTrashed()->updateOrCreate(['slug' => 'full-product-catalog'], [
            'title' => "{$site} Full Product Catalog",
            'type' => CatalogType::CATALOG,
            'description' => 'Every purifier and spare part in one PDF, with key specifications.',
            'file' => 'catalogs/full-product-catalog.pdf',
            'file_name' => 'full-product-catalog.pdf',
            'status' => true,
            'sort_order' => 1,
            'deleted_at' => null,
        ]);
    }

    private function brochure(Product $p, string $site, ?string $whatsapp): SimplePdf
    {
        $pdf = (new SimplePdf)
            ->heading($p->name)
            ->text(strtoupper("{$site} Water Solutions - Product Brochure"), 9)->spacer()
            ->text(collect([
                'Category: ' . ($p->categories->first()?->name ?? '-'),
                'Capacity: ' . ($p->capacity ?? '-'),
                'Purification: ' . (implode(' + ', $p->technologies ?? []) ?: '-'),
                'Warranty: ' . ($p->warranty ?? '-'),
                'Installation: ' . ($p->installation_included ? 'Free installation included' : 'On request'),
            ])->join("\n"))->spacer()
            ->subheading('Overview')->text((string) $p->description)->spacer()
            ->subheading('Key Features');

        foreach ($p->features ?? [] as $feature) {
            $pdf->text("-  {$feature}");
        }
        $pdf->spacer()->subheading('Technical Specifications');
        foreach ($p->specifications ?? [] as $label => $value) {
            $pdf->text("{$label}: {$value}");
        }

        return $pdf->spacer(20)->subheading("Book now on WhatsApp: {$whatsapp}");
    }
}
