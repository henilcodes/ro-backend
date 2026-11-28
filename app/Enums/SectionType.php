<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

/**
 * Every block a page can be built from.
 *
 * This enum is the single source of truth for:
 *  - which top-level fields a section uses           -> fields()
 *  - which fields each repeater item has             -> itemFields()
 *  - how many items are allowed (min / max)          -> minItems() / maxItems()
 *  - text length limits                              -> maxLength()
 *
 * Both the Filament form (PageSectionForm) and the API validation read from it,
 * so the admin can never save content the frontend layout can't display.
 */
enum SectionType: string implements HasLabel, HasDescription
{
    use HasOptions;

    case HERO = 'hero';
    case PAGE_HEADER = 'page_header';
    case TRUST_BADGES = 'trust_badges';
    case STATS = 'stats';
    case STEPS = 'steps';
    case ICON_CARDS = 'icon_cards';
    case TIMELINE = 'timeline';
    case GALLERY = 'gallery';
    case CONTENT_SPLIT = 'content_split';
    case HIGHLIGHT_BANNER = 'highlight_banner';
    case FAQ = 'faq';
    case CTA = 'cta';
    case FEATURED_PRODUCTS = 'featured_products';
    case SERVICES_GRID = 'services_grid';
    case TESTIMONIALS = 'testimonials';
    case CATALOGS = 'catalogs';

    public function getLabel(): string
    {
        return match ($this) {
            self::HERO => 'Hero Banner (Home)',
            self::PAGE_HEADER => 'Page Header',
            self::TRUST_BADGES => 'Trust Badges Strip',
            self::STATS => 'Statistics Counter',
            self::STEPS => 'Process Steps',
            self::ICON_CARDS => 'Icon Cards',
            self::TIMELINE => 'Timeline / Milestones',
            self::GALLERY => 'Image Gallery',
            self::CONTENT_SPLIT => 'Image + Text (Story)',
            self::HIGHLIGHT_BANNER => 'Highlight Banner',
            self::FAQ => 'FAQ Accordion',
            self::CTA => 'Call To Action',
            self::FEATURED_PRODUCTS => 'Featured Products Carousel',
            self::SERVICES_GRID => 'Services Grid',
            self::TESTIMONIALS => 'Customer Reviews',
            self::CATALOGS => 'Catalog Downloads',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::HERO => 'Large intro with headline, image, two buttons and up to 2 floating highlight cards.',
            self::PAGE_HEADER => 'Compact banner at the top of inner pages, with up to 3 quick facts.',
            self::TRUST_BADGES => '2–4 icon + text badges shown in a strip.',
            self::STATS => '2–4 big numbers (e.g. 2M+ Happy Customers).',
            self::STEPS => '2–4 numbered steps explaining a process.',
            self::ICON_CARDS => '1–8 cards with icon, title and description.',
            self::TIMELINE => '2–8 milestones with year, title and description.',
            self::GALLERY => '2–8 images with captions.',
            self::CONTENT_SPLIT => 'Image on one side, long text and checklist on the other.',
            self::HIGHLIGHT_BANNER => 'Tinted banner with a message and up to 4 highlight values.',
            self::FAQ => '1–20 question and answer pairs.',
            self::CTA => 'Closing banner with a heading and a button.',
            self::FEATURED_PRODUCTS => 'Auto-filled from products marked “Featured”.',
            self::SERVICES_GRID => 'Auto-filled from active services.',
            self::TESTIMONIALS => 'Auto-filled from active testimonials, with rating summary.',
            self::CATALOGS => 'Auto-filled from active catalog downloads.',
        };
    }

    /**
     * Top-level fields this section uses.
     * Possible: eyebrow, title, highlight, subtitle, body, image, icon, cta, secondary_cta
     */
    public function fields(): array
    {
        return match ($this) {
            self::HERO => ['eyebrow', 'title', 'highlight', 'subtitle', 'image', 'cta', 'secondary_cta'],
            self::PAGE_HEADER => ['eyebrow', 'title', 'highlight', 'subtitle', 'image', 'icon'],
            self::TRUST_BADGES => [],
            self::STATS => ['title'],
            self::STEPS, self::ICON_CARDS, self::TIMELINE, self::GALLERY, self::FAQ => ['eyebrow', 'title', 'subtitle'],
            self::CONTENT_SPLIT => ['eyebrow', 'title', 'body', 'image'],
            self::HIGHLIGHT_BANNER => ['icon', 'title', 'subtitle'],
            self::CTA => ['title', 'subtitle', 'cta', 'secondary_cta'],
            self::FEATURED_PRODUCTS => ['eyebrow', 'title', 'subtitle', 'cta'],
            self::SERVICES_GRID, self::TESTIMONIALS, self::CATALOGS => ['eyebrow', 'title', 'subtitle'],
        };
    }

    /** Fields that must be filled for this type. */
    public function requiredFields(): array
    {
        return match ($this) {
            self::TRUST_BADGES, self::STATS => [],
            self::CTA => ['title', 'cta'],
            default => ['title'],
        };
    }

    /**
     * Repeater item fields => admin label.
     * Possible keys: icon, image, value, title, description, link
     */
    public function itemFields(): array
    {
        return match ($this) {
            self::HERO => ['icon' => 'Icon', 'title' => 'Label', 'value' => 'Value'],
            self::PAGE_HEADER => ['icon' => 'Icon', 'title' => 'Fact'],
            self::TRUST_BADGES, self::ICON_CARDS => ['icon' => 'Icon', 'title' => 'Title', 'description' => 'Description'],
            self::STATS, self::HIGHLIGHT_BANNER => ['value' => 'Value', 'title' => 'Label'],
            self::STEPS => ['title' => 'Step Title', 'description' => 'Description'],
            self::TIMELINE => ['value' => 'Year', 'title' => 'Title', 'description' => 'Description'],
            self::GALLERY => ['image' => 'Image', 'title' => 'Caption', 'link' => 'Link (optional)'],
            self::CONTENT_SPLIT => ['title' => 'Checklist Point'],
            self::FAQ => ['title' => 'Question', 'description' => 'Answer'],
            default => [],
        };
    }

    /** Item fields that are required within each repeater item. */
    public function requiredItemFields(): array
    {
        $optional = $this === self::FAQ ? ['link', 'icon'] : ['link', 'description', 'icon'];

        return array_values(array_diff(array_keys($this->itemFields()), $optional));
    }

    public function minItems(): int
    {
        return match ($this) {
            self::TRUST_BADGES, self::STATS, self::STEPS, self::TIMELINE, self::GALLERY => 2,
            self::ICON_CARDS, self::FAQ => 1,
            default => 0,
        };
    }

    public function maxItems(): int
    {
        return match ($this) {
            self::HERO => 2,
            self::PAGE_HEADER => 3,
            self::TRUST_BADGES, self::STATS, self::STEPS, self::HIGHLIGHT_BANNER => 4,
            self::CONTENT_SPLIT => 6,
            self::ICON_CARDS, self::TIMELINE, self::GALLERY => 8,
            self::FAQ => 20,
            default => 0,
        };
    }

    public function hasItems(): bool
    {
        return $this->maxItems() > 0;
    }

    /** Section types whose list is loaded from another table. */
    public function isDynamic(): bool
    {
        return in_array($this, [self::FEATURED_PRODUCTS, self::SERVICES_GRID, self::TESTIMONIALS, self::CATALOGS], true);
    }

    /** Limits for how many records a dynamic section may show: [min, max, default]. */
    public function recordLimit(): ?array
    {
        return match ($this) {
            self::FEATURED_PRODUCTS => [3, 16, 8],
            self::SERVICES_GRID => [2, 12, 4],
            self::TESTIMONIALS => [2, 20, 6],
            self::CATALOGS => [1, 12, 6],
            default => null,
        };
    }

    /** Max character length per field. */
    public static function maxLength(string $field): int
    {
        return match ($field) {
            'eyebrow' => 60,
            'title' => 120,
            'highlight' => 40,
            'subtitle' => 400,
            'body' => 3000,
            'cta_label' => 30,
            'cta_link' => 255,
            'item_title' => 120,
            'item_value' => 20,
            'item_description' => 600,
            'item_link' => 255,
            default => 255,
        };
    }

    public function supportsVariant(): bool
    {
        return in_array($this, [self::STATS, self::CTA], true);
    }

    public function supportsImagePosition(): bool
    {
        return $this === self::CONTENT_SPLIT;
    }
}
