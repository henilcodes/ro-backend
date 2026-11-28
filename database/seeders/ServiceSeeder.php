<?php

namespace Database\Seeders;

use App\Models\Service;
use Database\Seeders\Concerns\SeedsMedia;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    use SeedsMedia;

    public function run(): void
    {
        $img = fn (string $id) => "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?w=600&h=450&fit=crop&q=80";

        $services = [
            [
                'slug' => 'installation', 'name' => 'RO Installation', 'icon' => 'Wrench', 'image' => $img('5691659'),
                'short_description' => 'Professional installation by certified technicians with complete setup, testing, and user training.',
                'price_label' => 'Free with purchase', 'duration' => '1-2 hours',
                'features' => ['Wall mounting & fitting', 'Water connection setup', 'Complete system testing', 'User demonstration'],
            ],
            [
                'slug' => 'repair', 'name' => 'Repair Service', 'icon' => 'Settings', 'image' => $img('5691660'),
                'short_description' => 'Expert diagnosis and repair of any RO purifier issues with genuine spare parts.',
                'price_label' => '₹299 + parts', 'duration' => '1-3 hours',
                'features' => ['Complete diagnosis', 'Leak detection & fixing', 'Motor/pump repair', 'Performance optimization'],
            ],
            [
                'slug' => 'amc', 'name' => 'Annual Maintenance', 'icon' => 'Calendar', 'image' => $img('416528'),
                'short_description' => 'Comprehensive annual package with scheduled visits, filter changes, and priority support.',
                'price_label' => '₹2,999/year', 'duration' => '4 visits/year',
                'features' => ['4 scheduled visits', 'Filter replacements included', 'Priority support', 'Free repair labor'],
            ],
            [
                'slug' => 'filter-replacement', 'name' => 'Filter Replacement', 'icon' => 'RefreshCw', 'image' => $img('1346155'),
                'short_description' => 'Regular filter replacement to ensure optimal water quality with genuine filters.',
                'price_label' => '₹199 + filters', 'duration' => '30-45 mins',
                'features' => ['Genuine PureTech filters', 'TDS level testing', 'Flow rate optimization', 'System sanitization'],
            ],
        ];

        foreach ($services as $i => $s) {
            Service::withTrashed()->updateOrCreate(['slug' => $s['slug']], [
                ...$s,
                'description' => $s['short_description'],
                'image' => $this->media($s['image'], 'services'),
                'is_featured' => true, 'is_bookable' => true, 'status' => true,
                'sort_order' => $i + 1, 'deleted_at' => null,
            ]);
        }
    }
}
