<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Database\Seeders\Concerns\SeedsMedia;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    use SeedsMedia;

    public function run(): void
    {
        $avatar = fn (string $id) => "https://images.unsplash.com/photo-{$id}?w=200&h=200&fit=crop&q=80";

        $rows = [
            ['Priya Sharma', 'Mumbai, Maharashtra', '1494790108377-be9c29b29330', 5, "Best water purifier I've ever used! The installation was quick and the technician was very professional. Water quality has improved significantly and my family loves the taste.", 'AquaPure 8L RO+UV+UF', '2025-12-10'],
            ['Rajesh Kumar', 'Delhi, NCR', '1507003211169-0a1dd7228f2d', 5, 'Excellent AMC service! The technicians are always on time and thorough. Filter changes are done regularly and water quality is consistently great. Highly recommended!', 'Annual Maintenance Plan', '2025-11-12'],
            ['Ananya Patel', 'Bangalore, Karnataka', '1438761681033-6461ffad8d80', 5, 'The smart features on this purifier are amazing! I can monitor water quality from my phone and get alerts for filter changes. Perfect for our tech-savvy family.', 'SmartRO 8L WiFi', '2025-10-08'],
            ['Vikram Singh', 'Jaipur, Rajasthan', '1500648767791-00dcc994a43e', 4, 'Great value for money! The alkaline water feature is excellent and the build quality is premium. Customer support was very helpful when I had questions.', 'AquaMax 10L Alkaline', '2025-09-15'],
            ['Meera Reddy', 'Hyderabad, Telangana', '1544005313-94ddf0286df2', 5, 'Compact design fits perfectly in my small kitchen. The water tastes pure and fresh. Installation team was professional and explained everything clearly.', 'EcoSmart 6L RO+UV', '2025-08-20'],
            ['Amit Verma', 'Chennai, Tamil Nadu', '1472099645785-5658abf4ff4e', 5, 'We bought this for our office and it handles the load perfectly. The commercial grade purification is excellent and maintenance is hassle-free with the AMC.', 'ProMax 12L Commercial', '2025-07-18'],
        ];

        foreach ($rows as $i => [$name, $location, $photo, $rating, $review, $product, $date]) {
            Testimonial::withTrashed()->updateOrCreate(['name' => $name, 'location' => $location], [
                'avatar' => $this->media($avatar($photo), 'testimonials'),
                'rating' => $rating, 'review' => $review, 'product_label' => $product,
                'reviewed_at' => $date, 'is_featured' => true, 'status' => true,
                'sort_order' => $i + 1, 'deleted_at' => null,
            ]);
        }
    }
}
