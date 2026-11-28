<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\PageTemplate;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /** Global site config + navigation, loaded once by the frontend. */
    public function __invoke(): JsonResponse
    {
        $navigation = Cache::remember('pages:navigation', now()->addHour(), fn () => Page::query()
            ->active()->ordered()
            ->where(fn ($q) => $q->where('show_in_header', true)->orWhere('show_in_footer', true))
            ->get(['title', 'slug', 'template', 'show_in_header', 'show_in_footer'])
            ->map(fn (Page $page) => [
                'title' => $page->title,
                'path' => $page->path(),
                'header' => $page->show_in_header,
                'footer' => $page->show_in_footer,
                'legal' => $page->template === PageTemplate::CONTENT,
            ])->values()->all());

        return response()->json([
            'data' => [
                ...SiteSettings::public(),
                'navigation' => $navigation,
            ],
        ]);
    }
}
