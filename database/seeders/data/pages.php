<?php

/*
| Page content of the current website, split into editable sections.
| Text tokens replaced on the frontend: {starting_price}, {count}, {site}.
| CTA link "whatsapp" opens a WhatsApp chat with the general enquiry message.
*/

$px = fn (string $id, int $w = 800, int $h = 800) => "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?w={$w}&h={$h}&fit=crop&q=75";

$policy = fn (string $title, array $paragraphs) => '<h2>' . e($title) . '</h2>' . collect($paragraphs)
    ->map(fn ($p) => is_array($p) ? '<h3>' . e($p[0]) . '</h3><p>' . e($p[1]) . '</p>' : '<p>' . e($p) . '</p>')
    ->join('');

return [
    [
        'title' => 'Home', 'slug' => 'home', 'template' => 'home', 'sort_order' => 1,
        'meta_title' => 'PureTech Water Purifiers | RO, UV & Alkaline for Indian Homes',
        'meta_description' => 'Buy PureTech RO, UV and alkaline water purifiers from Rs 3,999. Free installation, 2-year warranty and instant booking on WhatsApp.',
        'sections' => [
            [
                'key' => 'hero', 'type' => 'hero',
                'eyebrow' => "India's Most Trusted Water Purification Brand",
                'title' => 'Pure Water,', 'highlight' => 'Healthy Life',
                'subtitle' => 'Advanced RO + UV + Alkaline purifiers for every Indian home. Browse the range, book on WhatsApp in one tap — free installation and 2-year warranty included.',
                'image' => $px('416528'),
                'cta_label' => 'Book on WhatsApp', 'cta_link' => 'whatsapp',
                'secondary_cta_label' => 'Explore Products', 'secondary_cta_link' => '/products',
                'items' => [
                    ['icon' => 'Shield', 'title' => 'Warranty', 'value' => '2 Years'],
                    ['icon' => 'CheckCircle2', 'title' => 'Installation', 'value' => 'FREE'],
                ],
            ],
            [
                'key' => 'trust-badges', 'type' => 'trust_badges',
                'items' => [
                    ['icon' => 'Shield', 'title' => '2 Year Warranty', 'description' => 'Complete peace of mind'],
                    ['icon' => 'Truck', 'title' => 'Free Delivery', 'description' => 'Pan India shipping'],
                    ['icon' => 'Wrench', 'title' => 'Free Installation', 'description' => 'By certified technicians'],
                    ['icon' => 'Award', 'title' => 'ISO Certified', 'description' => 'Quality assured'],
                ],
            ],
            [
                'key' => 'featured-products', 'type' => 'featured_products',
                'eyebrow' => 'Best Sellers', 'title' => 'Featured Purifiers',
                'subtitle' => 'Showcase range — starting from {starting_price}',
                'cta_label' => 'View All Products', 'cta_link' => '/products',
                'settings' => ['limit' => 8],
            ],
            [
                'key' => 'how-it-works', 'type' => 'steps',
                'eyebrow' => 'Simple Process', 'title' => 'Book in 3 Easy Steps',
                'items' => [
                    ['title' => 'Browse Purifiers', 'description' => 'Explore our RO, UV and alkaline range with full specs.'],
                    ['title' => 'Tap Book on WhatsApp', 'description' => 'Send us the model — we reply instantly with the best offer.'],
                    ['title' => 'Free Installation', 'description' => 'Certified technician installs and demos it at your home.'],
                ],
            ],
            [
                'key' => 'stats', 'type' => 'stats', 'settings' => ['variant' => 'dark'],
                'items' => [
                    ['value' => '2M+', 'title' => 'Happy Customers'],
                    ['value' => '500+', 'title' => 'Service Centers'],
                    ['value' => '28', 'title' => 'States Covered'],
                    ['value' => '24/7', 'title' => 'Support Available'],
                ],
            ],
            [
                'key' => 'services', 'type' => 'services_grid',
                'eyebrow' => 'Professional Care', 'title' => 'Our Services',
                'subtitle' => 'Complete water purifier care at your doorstep',
                'settings' => ['limit' => 4],
            ],
            [
                'key' => 'reviews', 'type' => 'testimonials',
                'eyebrow' => 'Customer Reviews', 'title' => 'Loved by 2 million+ homes',
                'settings' => ['limit' => 6, 'show_summary' => true],
            ],
            [
                'key' => 'gallery', 'type' => 'gallery',
                'eyebrow' => 'Our Products', 'title' => 'Premium Water Purifiers',
                'subtitle' => 'Explore our range of advanced purifiers designed for every home',
                'items' => [
                    ['image' => $px('416528', 600, 600), 'title' => 'Smart RO', 'link' => '/products'],
                    ['image' => $px('1346155', 600, 600), 'title' => 'Pure Water', 'link' => '/products'],
                    ['image' => $px('327090', 600, 600), 'title' => 'Crystal Clear', 'link' => '/products'],
                    ['image' => 'https://images.pexels.com/photos/40784/drops-of-water-water-nature-liquid-40784.jpeg?w=600&h=600&fit=crop&q=75', 'title' => 'Fresh & Clean', 'link' => '/products'],
                ],
            ],
            [
                'key' => 'cta', 'type' => 'cta',
                'title' => 'Ready for pure water at home?',
                'subtitle' => 'Chat with our water experts on WhatsApp — get the right purifier, best price and free installation.',
                'cta_label' => 'Book on WhatsApp', 'cta_link' => 'whatsapp',
                'settings' => ['variant' => 'default'],
            ],
        ],
    ],

    [
        'title' => 'About', 'slug' => 'about', 'template' => 'about', 'sort_order' => 2, 'show_in_header' => true,
        'meta_title' => 'About PureTech | Pure Water for 2M+ Indian Homes',
        'meta_description' => 'Since 2010 PureTech has delivered ISO-certified water purifiers to over 2 million Indian homes with 500+ service centres nationwide.',
        'sections' => [
            [
                'key' => 'header', 'type' => 'page_header', 'icon' => 'Droplets',
                'eyebrow' => 'Est. 2010', 'title' => 'About', 'highlight' => 'PureTech',
                'subtitle' => "India's trusted water purification brand, delivering pure and healthy water to millions of homes since 2010.",
                'image' => 'https://images.unsplash.com/photo-1548839140-29a749e1cf4d?w=900&h=600&fit=crop&q=80',
            ],
            [
                'key' => 'story', 'type' => 'content_split',
                'eyebrow' => 'Since 2010', 'title' => 'Our Story',
                'body' => "Founded in 2010, PureTech started with a simple mission: to make pure, healthy drinking water accessible to every Indian household at affordable prices.\n\nWe pioneered the direct-to-customer model in the water purifier industry, eliminating middlemen to offer premium quality RO purifiers at up to 50% lower prices than traditional brands.\n\nToday, with over 2 million happy customers across India, we continue to innovate and lead the water purification industry with cutting-edge technology and unmatched service.",
                'image' => 'https://images.unsplash.com/photo-1559839914-17aae19cec71?w=800&h=600&fit=crop&q=80',
                'items' => [
                    ['title' => 'ISO 9001:2015 Certified'],
                    ['title' => 'Award-winning customer service'],
                    ['title' => 'Pan-India service network'],
                ],
                'settings' => ['image_position' => 'left'],
            ],
            [
                'key' => 'stats', 'type' => 'stats', 'settings' => ['variant' => 'primary'],
                'items' => [
                    ['value' => '2M+', 'title' => 'Happy Customers'],
                    ['value' => '14+', 'title' => 'Years Experience'],
                    ['value' => '500+', 'title' => 'Service Centers'],
                    ['value' => '28', 'title' => 'States Covered'],
                ],
            ],
            [
                'key' => 'values', 'type' => 'icon_cards',
                'eyebrow' => 'Our Values', 'title' => 'What drives us every day',
                'items' => [
                    ['icon' => 'Shield', 'title' => 'Quality First', 'description' => 'ISO certified manufacturing with rigorous quality checks at every stage'],
                    ['icon' => 'Factory', 'title' => 'Direct-to-Customer', 'description' => 'No middlemen means best prices and faster service for you'],
                    ['icon' => 'Users', 'title' => 'Customer Focus', 'description' => '24/7 dedicated support with trained service teams'],
                    ['icon' => 'Leaf', 'title' => 'Eco-Friendly', 'description' => 'Sustainable practices and water-saving technology'],
                ],
            ],
            [
                'key' => 'journey', 'type' => 'timeline',
                'eyebrow' => 'Our Journey', 'title' => 'Milestones that shaped us',
                'items' => [
                    ['value' => '2010', 'title' => 'Founded', 'description' => 'Started with a vision to provide pure water to every home'],
                    ['value' => '2014', 'title' => '100K Customers', 'description' => 'Reached our first major milestone'],
                    ['value' => '2018', 'title' => 'Pan-India Presence', 'description' => 'Expanded to all 28 states'],
                    ['value' => '2024', 'title' => '2M+ Happy Homes', 'description' => 'Serving millions of families across India'],
                ],
            ],
            [
                'key' => 'warranty', 'type' => 'highlight_banner', 'icon' => 'Award',
                'title' => 'Industry-Leading Warranty',
                'subtitle' => "All PureTech products come with comprehensive warranty coverage. Our commitment to quality means you're protected against any manufacturing defects.",
                'items' => [
                    ['value' => '2-3 Years', 'title' => 'Product Warranty'],
                    ['value' => 'Free', 'title' => 'Installation'],
                    ['value' => '24/7', 'title' => 'Support'],
                ],
            ],
            [
                'key' => 'cta', 'type' => 'cta',
                'title' => 'Ready to Experience Pure Water?',
                'subtitle' => 'Join millions of satisfied customers who trust PureTech for their water purification needs.',
                'cta_label' => 'Shop Now', 'cta_link' => '/products',
                'secondary_cta_label' => 'Chat on WhatsApp', 'secondary_cta_link' => 'whatsapp',
                'settings' => ['variant' => 'primary'],
            ],
        ],
    ],

    [
        'title' => 'Products', 'slug' => 'products', 'template' => 'products', 'sort_order' => 3,
        'meta_title' => 'Water Purifiers — RO, UV & Alkaline Models | PureTech',
        'meta_description' => 'Browse the full PureTech range of RO, UV and alkaline water purifiers. Filter by capacity and purification type, then book on WhatsApp.',
        'sections' => [
            [
                'key' => 'header', 'type' => 'page_header', 'icon' => 'Droplets',
                'eyebrow' => 'Full Range', 'title' => 'Our Products',
                'subtitle' => '{count} models on showcase • Starting from {starting_price}',
            ],
            [
                'key' => 'downloads', 'type' => 'catalogs',
                'eyebrow' => 'Downloads', 'title' => 'Catalogs & Brochures',
                'subtitle' => 'Get detailed specifications for every PureTech purifier — free PDF downloads.',
                'settings' => ['limit' => 6],
            ],
        ],
    ],

    [
        'title' => 'Services', 'slug' => 'services', 'template' => 'services', 'sort_order' => 4,
        'meta_title' => 'Water Purifier Service & Installation | PureTech',
        'meta_description' => 'Book RO installation, filter replacement, AMC and repair with certified PureTech technicians. Same-day slots available.',
        'sections' => [
            [
                'key' => 'header', 'type' => 'page_header', 'icon' => 'Wrench',
                'eyebrow' => 'Professional Care', 'title' => 'Our Services',
                'subtitle' => 'Professional water purifier care at your doorstep by certified technicians',
                'items' => [
                    ['icon' => 'Phone', 'title' => '1800-123-4567'],
                    ['icon' => 'Clock', 'title' => 'Same Day Service'],
                    ['icon' => 'BadgeCheck', 'title' => 'Certified Technicians'],
                ],
            ],
            [
                'key' => 'faq', 'type' => 'faq',
                'eyebrow' => 'FAQ', 'title' => 'Frequently Asked Questions',
                'subtitle' => 'Quick answers about installation, service and maintenance.',
                'items' => [
                    ['title' => 'How soon can a technician visit?', 'description' => 'Most bookings are confirmed within 30 minutes and visits are usually scheduled the same or next day, depending on your city and chosen slot.'],
                    ['title' => 'Is installation really free?', 'description' => 'Yes — installation, wall mounting, water connection and a full demo are free with every purifier that lists “Free Installation”.'],
                    ['title' => 'How often should filters be replaced?', 'description' => 'Sediment and carbon filters every 6 months, and the RO membrane every 12–18 months, depending on your water TDS and daily usage.'],
                    ['title' => 'What does the Annual Maintenance plan cover?', 'description' => '4 scheduled visits a year, filter replacements, priority support and free repair labour. Spare parts other than filters are charged separately.'],
                ],
            ],
        ],
    ],

    [
        'title' => 'Contact', 'slug' => 'contact', 'template' => 'contact', 'sort_order' => 5,
        'meta_title' => 'Contact PureTech | Water Purifier Support 24/7',
        'meta_description' => 'Talk to PureTech about purifiers, installation or service. Call, email or message us on WhatsApp — we reply within 24 hours.',
        'sections' => [
            [
                'key' => 'header', 'type' => 'page_header', 'icon' => 'Headphones',
                'eyebrow' => '24/7 Support', 'title' => 'Contact Us',
                'subtitle' => "We're here to help with any questions about our products or services",
            ],
        ],
    ],

    [
        'title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'template' => 'content', 'sort_order' => 10, 'show_in_footer' => true,
        'meta_description' => 'How PureTech collects, uses and protects your personal information.',
        'body' => $policy('Privacy Policy', [
            'This policy explains what information PureTech Industries Pvt. Ltd. collects when you use this website and how we use it.',
            ['Information we collect', 'When you send an enquiry, book a service or subscribe to our newsletter we collect the details you enter, such as your name, phone number, email and address.'],
            ['How we use it', 'We use your details only to respond to your enquiry, schedule service visits and, if you subscribed, send product updates. We never sell your information.'],
            ['Your choices', 'You can ask us to update or delete your details at any time by contacting support.'],
        ]),
    ],
    [
        'title' => 'Terms of Service', 'slug' => 'terms-of-service', 'template' => 'content', 'sort_order' => 11, 'show_in_footer' => true,
        'meta_description' => 'Terms that apply when you use the PureTech website and services.',
        'body' => $policy('Terms of Service', [
            'By using this website you agree to these terms.',
            ['Product information', 'We try to keep product details and specifications accurate, but they may change without notice. Final pricing is confirmed at the time of booking.'],
            ['Service bookings', 'Booking requests are confirmed by our team by phone or WhatsApp. Visit times depend on technician availability in your area.'],
        ]),
    ],
    [
        'title' => 'Refund Policy', 'slug' => 'refund-policy', 'template' => 'content', 'sort_order' => 12, 'show_in_footer' => true,
        'meta_description' => 'Returns, replacements and refunds for PureTech purchases.',
        'body' => $policy('Refund Policy', [
            'We want you to be happy with your purifier.',
            ['Returns', 'Unused products in original packaging can be returned within 7 days of delivery.'],
            ['Refunds', 'Approved refunds are processed to the original payment method within 7–10 working days.'],
        ]),
    ],
];
