<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CatalogResource;
use App\Models\Catalog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Enums\CatalogType;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CatalogController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'type' => ['nullable', Rule::enum(CatalogType::class)],
            'product' => ['nullable', 'string', 'max:120'],
        ]);

        return CatalogResource::collection(
            Catalog::query()->active()->ordered()
                ->when($request->input('type'), fn ($q, $type) => $q->where('type', $type))
                ->when($request->input('product'), fn ($q, $slug) => $q->whereHas('product', fn ($p) => $p->where('slug', $slug)))
                ->get()
        );
    }

    public function download(string $slug): StreamedResponse
    {
        $catalog = Catalog::query()->active()->where('slug', $slug)->firstOrFail();
        $disk = Storage::disk(Catalog::DISK);

        abort_unless($catalog->file && $disk->exists($catalog->file), 404, 'File not available.');

        $catalog->increment('download_count');

        return $disk->download($catalog->file, $catalog->downloadName());
    }
}
