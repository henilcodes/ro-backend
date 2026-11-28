<?php

namespace Tests\Feature\Website;

use App\Enums\EnquiryStatus;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\Catalogs\Pages\ManageCatalogs;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\Enquiries\Pages\ViewEnquiry;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\SitePages\Pages\CreateSitePage;
use App\Filament\Resources\SitePages\Pages\EditSitePage;
use App\Filament\Resources\SitePages\RelationManagers\SectionsRelationManager;
use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Catalog;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use App\Support\SiteSettings;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase, SeedsWebsite;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedWebsite();
        $this->actingAs($this->admin());
    }

    public function test_every_website_admin_screen_renders(): void
    {
        $product = Product::first();
        $service = Service::first();
        $page = Page::where('slug', 'home')->first();
        $enquiry = Enquiry::create(['type' => 'contact', 'name' => 'Test', 'phone' => '9876543210', 'subject' => 'Hi', 'message' => 'Hello there']);

        $urls = [
            '/', '/products', '/products/create', "/products/{$product->id}", "/products/{$product->id}/edit",
            '/categories', '/services', '/services/create', "/services/{$service->id}/edit",
            '/testimonials', '/catalogs', '/website/pages', '/website/pages/create', "/website/pages/{$page->id}/edit",
            '/enquiries', "/enquiries/{$enquiry->id}", '/newsletter-subscribers', '/settings/site',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_product_form_creates_and_edits(): void
    {
        $category = Category::first();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'PureTech Test 9L RO+UV',
                'slug' => 'puretech-test-9l-ro-uv',
                'sku' => 'TEST-9L',
                'categories' => [$category->id],
                'short_description' => 'A test purifier for the test suite',
                'description' => 'Long description of the test purifier, comfortably over thirty characters.',
                'selling_price' => 9999,
                'mrp' => 12999,
                'unit' => 'pcs',
                'unit_value' => 1,
                'status' => true,
                'technologies' => ['RO', 'UV'],
                'capacity' => '9L',
                'warranty' => '2 Years',
                'features' => ['Fast purification', 'LED indicators'],
                'specifications' => ['Storage Capacity' => '9 Liters'],
                'images' => [UploadedFile::fake()->image('purifier.jpg', 600, 600)],
                'rating' => 4.5,
                'review_count' => 10,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $product = Product::where('sku', 'TEST-9L')->firstOrFail();
        $this->assertSame(['RO', 'UV'], $product->technologies);
        $this->assertSame(['Storage Capacity' => '9 Liters'], $product->specifications);
        $this->assertCount(1, $product->images);
        $this->assertTrue($product->categories->contains($category));

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['mrp' => 100]) // MRP lower than selling price
            ->call('save')
            ->assertHasFormErrors(['mrp']);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['is_featured' => true, 'in_stock' => false])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertTrue($product->fresh()->is_featured);
    }

    public function test_service_form_creates_and_edits(): void
    {
        Livewire::test(CreateService::class)
            ->fillForm([
                'name' => 'Deep Cleaning', 'slug' => 'deep-cleaning', 'icon' => 'Sparkles',
                'short_description' => 'Full tank and pipe sanitisation.', 'price_label' => '₹499', 'duration' => '1 hour',
                'features' => ['Tank sanitisation', 'Pipe flush'], 'status' => true, 'is_bookable' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $service = Service::where('slug', 'deep-cleaning')->firstOrFail();
        $this->assertSame('Sparkles', $service->icon->value);

        Livewire::test(EditService::class, ['record' => $service->getRouteKey()])
            ->fillForm(['features' => []])
            ->call('save')
            ->assertHasFormErrors(['features']);
    }

    public function test_page_and_sections_enforce_min_max_items(): void
    {
        $undoRepeaterFake = Repeater::fake(); // predictable repeater item keys in tests

        $page = Page::where('slug', 'home')->firstOrFail();
        $component = fn () => Livewire::test(SectionsRelationManager::class, ['ownerRecord' => $page, 'pageClass' => EditSitePage::class]);

        // Stats need 2–4 items: one item is rejected.
        $component()->callTableAction(CreateAction::class, data: [
            'type' => 'stats', 'key' => 'more-stats', 'status' => true,
            'items' => [['value' => '1', 'title' => 'Only one']],
        ])->assertHasTableActionErrors(['items']);

        // Five trust badges exceeds the max of 4.
        $five = array_fill(0, 5, ['icon' => 'Shield', 'title' => 'Badge', 'description' => 'x']);
        $component()->callTableAction(CreateAction::class, data: [
            'type' => 'trust_badges', 'key' => 'too-many', 'status' => true, 'items' => $five,
        ])->assertHasTableActionErrors(['items']);

        // Duplicate key on the same page is rejected.
        $component()->callTableAction(CreateAction::class, data: [
            'type' => 'cta', 'key' => 'hero', 'title' => 'Dup', 'cta_label' => 'Go', 'cta_link' => '/',
        ])->assertHasTableActionErrors(['key']);

        // A valid FAQ section saves.
        $component()->callTableAction(CreateAction::class, data: [
            'type' => 'faq', 'key' => 'faq', 'title' => 'Questions', 'status' => true,
            'items' => [['title' => 'Is it free?', 'description' => 'Yes.']],
        ])->assertHasNoTableActionErrors();
        $this->assertDatabaseHas('page_sections', ['page_id' => $page->id, 'key' => 'faq', 'type' => 'faq']);

        // Editing an existing section saves too.
        $hero = $page->sections()->where('key', 'hero')->first();
        $component()->callTableAction(EditAction::class, $hero, data: ['title' => 'Cleaner Water,'])->assertHasNoTableActionErrors();
        $this->assertSame('Cleaner Water,', $hero->fresh()->title);
        $this->getJson('/api/v1/pages/home')->assertJsonPath('data.sections.0.title', 'Cleaner Water,');
    }

    public function test_content_page_create(): void
    {
        Livewire::test(CreateSitePage::class)
            ->fillForm(['title' => 'Shipping Policy', 'slug' => 'shipping-policy', 'template' => 'content', 'body' => '<p>Ships in 2 days.</p>', 'status' => true, 'show_in_footer' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->getJson('/api/v1/pages/shipping-policy')->assertOk()->assertJsonPath('data.path', '/p/shipping-policy');
    }

    public function test_site_settings_save_and_validate(): void
    {
        Livewire::test(ManageSiteSettings::class)
            ->fillForm(['whatsapp_number' => '+91 123', 'time_slots' => []])
            ->call('save')
            ->assertHasFormErrors(['whatsapp_number', 'time_slots']);

        Livewire::test(ManageSiteSettings::class)
            ->fillForm(['whatsapp_number' => '919999999999', 'site_name' => 'AquaCo', 'show_prices' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('919999999999', SiteSettings::get('whatsapp_number'));
        $this->getJson('/api/v1/settings')->assertJsonPath('data.site_name', 'AquaCo')->assertJsonPath('data.show_prices', true);
    }

    public function test_testimonial_category_and_catalog_upload(): void
    {
        Livewire::test(ManageTestimonials::class)
            ->callAction(CreateAction::class, data: ['name' => 'Neha', 'rating' => 5, 'review' => 'Wonderful purifier and great service team.', 'status' => true])
            ->assertHasNoActionErrors();
        $this->assertDatabaseHas('testimonials', ['name' => 'Neha']);

        Livewire::test(ManageTestimonials::class)
            ->callAction(CreateAction::class, data: ['name' => 'N', 'rating' => 5, 'review' => 'short'])
            ->assertHasActionErrors(['name', 'review']);

        Livewire::test(ManageCategories::class)
            ->callAction(CreateAction::class, data: ['name' => 'Water Softeners', 'slug' => 'water-softeners', 'status' => true])
            ->assertHasNoActionErrors();
        $this->assertDatabaseHas('categories', ['slug' => 'water-softeners']);

        Livewire::test(ManageCatalogs::class)
            ->callAction(CreateAction::class, data: [
                'title' => 'Price List 2026', 'slug' => 'price-list-2026', 'type' => 'price_list', 'status' => true,
                'file' => UploadedFile::fake()->create('price-list.pdf', 120, 'application/pdf'),
            ])
            ->assertHasNoActionErrors();

        $catalog = Catalog::where('slug', 'price-list-2026')->firstOrFail();
        $this->assertNotNull($catalog->file_size);
        $this->get('/api/v1/catalogs/price-list-2026/download')->assertOk();

        Livewire::test(ManageCatalogs::class)
            ->callAction(CreateAction::class, data: [
                'title' => 'Bad file', 'slug' => 'bad-file', 'type' => 'catalog',
                'file' => UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload'),
            ])
            ->assertHasActionErrors(['file']);
    }

    public function test_enquiry_status_update(): void
    {
        $enquiry = Enquiry::create(['type' => 'service_booking', 'name' => 'Asha', 'phone' => '9876543210', 'subject' => 'Repair']);

        Livewire::test(ViewEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->callAction('updateStatus', data: ['status' => EnquiryStatus::SCHEDULED->value, 'admin_notes' => 'Visit Tue 10am'])
            ->assertHasNoActionErrors();

        $enquiry->refresh();
        $this->assertSame(EnquiryStatus::SCHEDULED, $enquiry->status);
        $this->assertNotNull($enquiry->contacted_at);
    }

    public function test_staff_user_cannot_edit_content(): void
    {
        $this->actingAs($this->staff());

        $this->get('/settings/site')->assertForbidden();
        $this->get('/services/create')->assertForbidden();
        $this->get('/services')->assertOk();
    }
}
