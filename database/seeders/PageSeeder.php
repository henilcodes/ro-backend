<?php

namespace Database\Seeders;

use App\Models\Page;
use Database\Seeders\Concerns\SeedsMedia;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    use SeedsMedia;

    public function run(): void
    {
        foreach (require __DIR__ . '/data/pages.php' as $data) {
            $sections = $data['sections'] ?? [];
            unset($data['sections']);

            $page = Page::withTrashed()->updateOrCreate(['slug' => $data['slug']], [
                'status' => true, 'show_in_header' => false, 'show_in_footer' => false,
                ...$data,
                'deleted_at' => null,
            ]);

            foreach ($sections as $i => $section) {
                if (isset($section['image'])) {
                    $section['image'] = $this->media($section['image'], 'pages');
                }
                foreach ($section['items'] ?? [] as $k => $item) {
                    if (isset($item['image'])) {
                        $section['items'][$k]['image'] = $this->media($item['image'], 'pages');
                    }
                }

                $page->sections()->updateOrCreate(
                    ['key' => $section['key']],
                    [...$section, 'status' => true, 'sort_order' => $i + 1]
                );
            }

            $page->flushCache();
        }
    }
}
