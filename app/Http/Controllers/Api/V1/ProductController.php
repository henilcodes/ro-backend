<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ProductSort;
use App\Enums\PurificationTechnology;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProductIndexRequest;
use App\Http\Resources\Api\ProductDetailResource;
use App\Http\Resources\Api\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();

        $query = Product::query()
            ->published()
            ->with('categories:id,name,slug')
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(fn (Builder $w) => $w
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%"));
            })
            ->when($filters['category'] ?? null, fn (Builder $q, string $slug) => $q->whereHas('categories', fn ($c) => $c->where('slug', $slug)))
            ->when($filters['technology'] ?? null, fn (Builder $q, array $tech) => $q->where(function (Builder $w) use ($tech) {
                foreach ($tech as $t) {
                    // Quoted-token match works on MySQL and SQLite (and with table prefixes).
                    $w->orWhere('technologies', 'like', '%"' . $t . '"%');
                }
            }))
            ->when($filters['capacity'] ?? null, fn (Builder $q, array $caps) => $q->whereIn('capacity', $caps))
            ->when($request->boolean('in_stock'), fn (Builder $q) => $q->where('in_stock', true))
            ->when($request->boolean('featured'), fn (Builder $q) => $q->where('is_featured', true));

        $sort = ProductSort::tryFrom($filters['sort'] ?? '') ?? ProductSort::POPULARITY;
        $sort->apply($query)->orderBy('sort_order');

        $products = $query->paginate((int) ($filters['per_page'] ?? 24))->withQueryString();

        return ProductResource::collection($products);
    }

    /** Options for the filter sidebar. */
    public function filters(): JsonResponse
    {
        $published = Product::query()->published();

        $capacities = (clone $published)->whereNotNull('capacity')->distinct()->pluck('capacity')
            ->reject(fn ($c) => in_array(strtoupper($c), ['N/A', 'NA', '-'], true))
            ->sortBy(fn ($c) => (float) $c)->values();

        $usedTech = (clone $published)->pluck('technologies')->flatten()->filter()->unique()->all();

        return response()->json([
            'data' => [
                'categories' => Category::query()->active()->ordered()
                    ->whereHas('products', fn ($q) => $q->where('status', true))
                    ->get(['name', 'slug']),
                'technologies' => collect(PurificationTechnology::cases())
                    ->filter(fn ($t) => in_array($t->value, $usedTech, true))
                    ->map(fn ($t) => ['value' => $t->value, 'label' => $t->value])->values(),
                'capacities' => $capacities,
                'sorts' => ProductSort::toArray(),
                'total' => (clone $published)->count(),
                'starting_price' => (int) hcSetting('starting_price'),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::query()
            ->published()
            // Also accept the SKU so legacy links like /products/pt-ro-001 keep working.
            ->where(fn (Builder $q) => $q->where('slug', $slug)->orWhere('sku', $slug))
            ->with(['categories:id,name,slug', 'brochure'])
            ->firstOrFail();

        $categoryIds = $product->categories->pluck('id');

        $base = fn () => Product::query()
            ->published()
            ->whereKeyNot($product->getKey())
            ->with('categories:id,name,slug')
            ->orderByDesc('review_count');

        // Same category first, then top up with other popular products.
        $related = $categoryIds->isEmpty() ? collect() : $base()
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds))
            ->limit(4)
            ->get();

        if ($related->count() < 4) {
            $related = $related->concat(
                $base()->whereNotIn('id', $related->pluck('id')->all())->limit(4 - $related->count())->get()
            );
        }

        return response()->json([
            'data' => new ProductDetailResource($product),
            'related' => ProductResource::collection($related),
        ]);
    }
}
