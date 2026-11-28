<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TestimonialController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['limit' => ['nullable', 'integer', 'min:1', 'max:50']]);

        $testimonials = Testimonial::query()->active()->ordered()
            ->with('product:id,name')
            ->limit($request->integer('limit', 12))
            ->get();

        return TestimonialResource::collection($testimonials)->additional([
            'summary' => [
                'average' => (float) hcSetting('rating_value'),
                'count_label' => hcSetting('rating_count_label'),
                'breakdown' => $this->breakdown(),
            ],
        ]);
    }

    /** Star distribution (5..1) in percent, from active testimonials. */
    private function breakdown(): array
    {
        $counts = Testimonial::query()->active()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $sum = max(1, $counts->sum());

        return collect([5, 4, 3, 2, 1])
            ->map(fn ($stars) => ['stars' => $stars, 'percent' => (int) round(($counts[$stars] ?? 0) / $sum * 100)])
            ->all();
    }
}
