<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\PageResource;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;

class PageController extends Controller
{
    public function show(string $slug): PageResource
    {
        $page = Cache::remember(Page::cacheKey($slug), now()->addHour(), fn () => Page::query()
            ->active()
            ->where('slug', $slug)
            ->with('activeSections')
            ->first());

        abort_unless($page, 404, 'Page not found.');

        return new PageResource($page);
    }
}
