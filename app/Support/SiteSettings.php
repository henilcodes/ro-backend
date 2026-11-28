<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Key/value site configuration edited from the "Site Settings" Filament page.
 * DEFAULTS doubles as the list of allowed keys and their group.
 */
class SiteSettings
{
    public const CACHE_KEY = 'site_settings';

    /** group => [key => default] */
    public const DEFAULTS = [
        'general' => [
            'site_name' => 'PureTech',
            'site_tagline' => 'Pure Water, Healthy Life',
            'company_name' => 'PureTech Industries Pvt. Ltd.',
            'footer_about' => "India's trusted water purification brand. Delivering pure, healthy water to millions of homes since 2010.",
            'logo' => null,
            'copyright_text' => '© {year} PureTech Industries Pvt. Ltd. All rights reserved.',
            'starting_price' => 3999,
            'show_prices' => false,
            'announcement_enabled' => true,
            'announcement_text' => 'Free installation + 2-year warranty on every purifier',
            'announcement_link' => '/products',
        ],
        'contact' => [
            'whatsapp_number' => '919724999528',
            'whatsapp_display' => '+91 97249 99528',
            'primary_phone' => '+919724999528',
            'phones' => [
                ['label' => 'Toll Free', 'number' => '1800-123-4567'],
                ['label' => 'Sales', 'number' => '+91 98765 43210'],
            ],
            'emails' => [
                ['label' => 'Support', 'email' => 'support@puretech.com'],
                ['label' => 'Sales', 'email' => 'sales@puretech.com'],
            ],
            'address' => "PureTech Industries Pvt. Ltd.\nPlot 42, Industrial Area\nGurugram, Haryana 122001",
            'map_embed_url' => 'https://www.google.com/maps?q=Gurugram,Haryana&output=embed',
            'map_link' => 'https://maps.google.com/?q=Gurugram,Haryana',
            'business_hours' => [
                ['label' => 'Mon - Sat', 'value' => '9:00 AM - 8:00 PM'],
                ['label' => 'Sunday', 'value' => '10:00 AM - 6:00 PM'],
            ],
            'support_label' => 'Sales & Support: 24/7',
        ],
        'social' => [
            'social_links' => [
                ['platform' => 'facebook', 'url' => 'https://facebook.com'],
                ['platform' => 'twitter', 'url' => 'https://x.com'],
                ['platform' => 'instagram', 'url' => 'https://instagram.com'],
                ['platform' => 'youtube', 'url' => 'https://youtube.com'],
            ],
        ],
        'whatsapp' => [
            'whatsapp_general_message' => "Hello {site}! 👋\n\nI would like to know more about {context}. Please guide me.",
            'whatsapp_product_message' => "Hello {site}! 👋\n\nI am interested in booking this water purifier:\n\n*{product}*\n\nPlease share availability, price and installation details.\n\n{link}",
            'whatsapp_service_message' => "Hello {site}! 👋\n\nI would like to book the service:\n\n*{service}*\n\nPlease share the available slots.",
        ],
        'booking' => [
            'time_slots' => [
                '9:00 AM - 11:00 AM',
                '11:00 AM - 1:00 PM',
                '2:00 PM - 4:00 PM',
                '4:00 PM - 6:00 PM',
                '6:00 PM - 8:00 PM',
            ],
            'booking_max_days_ahead' => 60,
            'booking_success_message' => 'Our technician will contact you within 30 minutes to confirm the appointment.',
            'contact_success_message' => "Thanks for reaching out! We'll get back to you within 24 hours.",
            'notify_email' => null,
        ],
        'seo' => [
            'meta_title' => 'PureTech Water Purifiers | RO, UV & Alkaline for Indian Homes',
            'meta_description' => 'Buy PureTech RO, UV and alkaline water purifiers from Rs 3,999. Free installation, 2-year warranty and instant booking on WhatsApp.',
            'og_image' => null,
            'rating_value' => 4.9,
            'rating_count_label' => '10,000+ verified reviews',
        ],
    ];

    /** Keys never exposed by the public API. */
    public const PRIVATE_KEYS = ['notify_email'];

    /** Keys holding uploaded media paths (converted to URLs for the API). */
    public const MEDIA_KEYS = ['logo', 'og_image'];

    public static function defaults(): array
    {
        return array_merge(...array_values(self::DEFAULTS));
    }

    public static function groupOf(string $key): string
    {
        foreach (self::DEFAULTS as $group => $keys) {
            if (array_key_exists($key, $keys)) {
                return $group;
            }
        }

        return 'general';
    }

    /** All settings: stored values merged over defaults. */
    public static function all(): array
    {
        return array_merge(self::defaults(), self::stored());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();

        return array_key_exists($key, $all) && $all[$key] !== null ? $all[$key] : $default;
    }

    public static function setMany(array $values): void
    {
        $allowed = self::defaults();

        foreach ($values as $key => $value) {
            if (! array_key_exists($key, $allowed)) {
                continue;
            }
            Setting::updateOrCreate(['key' => $key], ['group' => self::groupOf($key), 'value' => $value]);
        }

        self::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Payload for GET /api/v1/settings. */
    public static function public(): array
    {
        $all = self::all();

        foreach (self::PRIVATE_KEYS as $key) {
            unset($all[$key]);
        }
        foreach (self::MEDIA_KEYS as $key) {
            $all[$key] = hcMediaUrl($all[$key] ?? null);
        }

        $all['copyright_text'] = str_replace('{year}', (string) now()->year, (string) $all['copyright_text']);
        $all['starting_price'] = (int) $all['starting_price'];
        $all['show_prices'] = (bool) $all['show_prices'];
        $all['announcement_enabled'] = (bool) $all['announcement_enabled'];
        $all['rating_value'] = (float) $all['rating_value'];
        $all['address_lines'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $all['address']))));

        return $all;
    }

    private static function stored(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                if (! Schema::hasTable((new Setting)->getTable())) {
                    return [];
                }

                return Setting::query()->pluck('value', 'key')->all();
            });
        } catch (Throwable) {
            // DB not reachable (e.g. during install) — fall back to defaults.
            return [];
        }
    }
}
