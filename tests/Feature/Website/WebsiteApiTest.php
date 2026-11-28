<?php

namespace Tests\Feature\Website;

use App\Enums\EnquiryType;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class WebsiteApiTest extends TestCase
{
    use RefreshDatabase, SeedsWebsite;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedWebsite();
        RateLimiter::clear('api-forms');
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
    }

    public function test_settings_and_every_seeded_page_load(): void
    {
        $this->getJson('/api/v1/settings')->assertOk()
            ->assertJsonPath('data.whatsapp_number', '919724999528')
            ->assertJsonMissingPath('data.notify_email')
            ->assertJsonCount(4, 'data.navigation'); // About (header) + 3 policy pages (footer)

        foreach (['home', 'about', 'products', 'services', 'contact', 'privacy-policy'] as $slug) {
            $this->getJson("/api/v1/pages/{$slug}")->assertOk()->assertJsonPath('data.slug', $slug);
        }

        $this->getJson('/api/v1/pages/home')->assertJsonPath('data.sections.0.type', 'hero')
            ->assertJsonCount(9, 'data.sections');
        $this->getJson('/api/v1/pages/missing')->assertNotFound()->assertJson(['message' => 'Page not found.']);
    }

    public function test_hidden_section_is_not_returned(): void
    {
        \App\Models\PageSection::where('key', 'gallery')->update(['status' => false]);
        \Illuminate\Support\Facades\Cache::flush();

        $keys = collect($this->getJson('/api/v1/pages/home')->json('data.sections'))->pluck('key');
        $this->assertNotContains('gallery', $keys);
    }

    public function test_product_listing_filters_and_detail(): void
    {
        $this->getJson('/api/v1/products')->assertOk()->assertJsonPath('meta.total', 12)
            ->assertJsonPath('data.0.price', null); // prices hidden by default
        $this->getJson('/api/v1/products?technology=Alkaline')->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/products?category=filters-parts')->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/products?in_stock=1')->assertJsonPath('meta.total', 11);
        $this->getJson('/api/v1/products?sort=bogus')->assertUnprocessable()->assertJsonValidationErrors('sort');

        $this->getJson('/api/v1/products/puretech-aquapure-8l-ro-uv-uf')->assertOk()
            ->assertJsonPath('data.technologies', ['RO', 'UV', 'UF'])
            ->assertJsonCount(8, 'data.specifications')
            ->assertJsonPath('data.brochure.type', 'brochure')
            ->assertJsonCount(4, 'related');

        $this->getJson('/api/v1/products/pt-ro-001')->assertOk()->assertJsonPath('data.slug', 'puretech-aquapure-8l-ro-uv-uf');
    }

    public function test_prices_show_when_enabled(): void
    {
        \App\Support\SiteSettings::setMany(['show_prices' => true]);

        $this->getJson('/api/v1/products/pt-ro-001')->assertJsonPath('data.price', 12999)->assertJsonPath('data.discount_percent', 32);
    }

    public function test_catalog_download_counts(): void
    {
        $this->get('/api/v1/catalogs/full-product-catalog/download')->assertOk()->assertDownload('full-product-catalog.pdf');
        $this->getJson('/api/v1/catalogs?type=catalog')->assertJsonPath('data.0.download_count', 1);
    }

    public function test_contact_form_saves_and_validates(): void
    {
        $this->postJson('/api/v1/enquiries/contact', [
            'name' => 'Ravi Kumar', 'email' => 'ravi@example.com', 'phone' => '+91 98765-43210',
            'subject' => 'Purifier advice', 'message' => 'Which purifier suits 1200 TDS water?',
        ])->assertCreated()->assertJsonStructure(['message', 'data' => ['reference']]);

        $this->assertDatabaseHas('enquiries', ['name' => 'Ravi Kumar', 'phone' => '9876543210', 'type' => 'contact', 'status' => 'new']);
        $this->assertSame(1, $this->admin()->notifications()->count(), 'Admin gets a bell notification');

        $this->postJson('/api/v1/enquiries/contact', ['name' => 'X1', 'email' => 'nope', 'subject' => 'a', 'message' => 'short'])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        // Honeypot
        $this->postJson('/api/v1/enquiries/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'subject' => 'Buy now', 'message' => 'Spam spam spam spam', 'website' => 'http://spam',
        ])->assertUnprocessable()->assertJsonValidationErrors('website');

        $this->assertSame(1, Enquiry::count());
    }

    public function test_service_booking_saves_and_validates(): void
    {
        $payload = [
            'service' => 'repair', 'name' => 'Sita Devi', 'phone' => '9876543210', 'address' => '12 MG Road',
            'city' => 'Gurugram', 'pincode' => '122001', 'preferred_date' => now()->addDay()->toDateString(),
            'time_slot' => '9:00 AM - 11:00 AM',
        ];

        $this->postJson('/api/v1/enquiries/service-booking', $payload)->assertCreated()->assertJsonPath('data.service', 'Repair Service');
        $enquiry = Enquiry::firstOrFail();
        $this->assertSame(EnquiryType::SERVICE_BOOKING, $enquiry->type);
        $this->assertStringStartsWith('SB', $enquiry->reference);
        $this->assertNotNull($enquiry->service_id);

        $this->postJson('/api/v1/enquiries/service-booking', [
            ...$payload, 'pincode' => '12', 'preferred_date' => now()->subDay()->toDateString(), 'time_slot' => 'midnight',
        ])->assertUnprocessable()->assertJsonValidationErrors(['pincode', 'preferred_date', 'time_slot']);

        $this->postJson('/api/v1/enquiries/service-booking', [...$payload, 'preferred_date' => now()->addYears(2)->toDateString()])
            ->assertJsonValidationErrors('preferred_date');
    }

    public function test_newsletter_is_idempotent(): void
    {
        $this->postJson('/api/v1/newsletter', ['email' => 'Fan@Example.com'])->assertCreated();
        $this->postJson('/api/v1/newsletter', ['email' => 'fan@example.com'])->assertOk();
        $this->postJson('/api/v1/newsletter', ['email' => 'not-an-email'])->assertUnprocessable();
        $this->assertSame(1, NewsletterSubscriber::count());
    }
}
