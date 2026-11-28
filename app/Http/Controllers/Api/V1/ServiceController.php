<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['featured' => ['nullable', 'boolean'], 'limit' => ['nullable', 'integer', 'min:1', 'max:50']]);

        return ServiceResource::collection(
            Service::query()->active()->ordered()
                ->when($request->boolean('featured'), fn ($q) => $q->where('is_featured', true))
                ->when($request->integer('limit'), fn ($q, $limit) => $q->limit($limit))
                ->get()
        );
    }

    public function show(string $slug): ServiceResource
    {
        return new ServiceResource(Service::query()->active()->where('slug', $slug)->firstOrFail());
    }
}
