<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Company Profile
    |--------------------------------------------------------------------------
    |
    | Central content for the B.Fern Apparel marketing website. Edit these
    | values to update copy across the site without touching the views.
    |
    */

    'name' => 'B.Fern Apparel',

    'tagline' => 'A Leading Name in Apparel Liquidation',

    'short_description' => 'B.Fern Apparel is one of the largest apparel liquidators in the United States, with over 20 years of experience connecting leading brands with buyers. We are authorized to purchase merchandise overseas for 50 brands, handling men\'s, women\'s, and children\'s knit and woven apparel through an international network of offices.',

    'boilerplate' => 'B.Fern Apparel is a leading U.S. apparel liquidator with 20+ years of experience, authorized relationships with 50 brands, and an international network across Asia, North Africa, and the Middle East, with a showroom at 525 Seventh Avenue, New York.',

    'leadership_messages' => [
        [
            'eyebrow' => 'Message from our President',
            'name' => 'Brad Fern',
            'title' => 'President of B.Fern Apparel Inc',
            'photo' => 'images/teams/brad-fern.jpg',
            'heading' => 'Trust, built one shipment at a time',
            'body' => [
                'For more than two decades, our promise has stayed the same: treat every brand, every buyer, and every shipment with the care we would expect for our own business. That commitment is what turns a single transaction into a relationship that lasts for years.',
                'We are proud of the trust our brand partners place in us and of the buyers who rely on our team for quality, consistency, and integrity. As we continue to grow across markets, we remain focused on the details that matter — authorized sourcing, dependable communication, and merchandise that meets expectations.',
                'Thank you for being part of the B.Fern Apparel story. We look forward to what we will build together next.',
            ],
        ],
        [
            'eyebrow' => 'Message from our Vice President (Sales)',
            'name' => 'Jeffrey Charen',
            'title' => 'Vice President (Sales)',
            'photo' => 'images/teams/jeffrey-charen.jpeg',
            'heading' => 'Sales built on trust and follow-through',
            'body' => [
                'At B.Fern Apparel, every sale begins with listening. We take the time to understand what our buyers are looking for, then respond with clear information, dependable availability, and a realistic view of what we can deliver.',
                'Our customers stay with us because we do what we say we will do. From the first inquiry to the final shipment, our sales team focuses on responsive communication, consistent quality, and the kind of service that makes doing business easier.',
                'I am proud to work alongside a team that values long-term relationships over short-term wins. Whether you are a longtime partner or considering B.Fern Apparel for the first time, we appreciate the opportunity to earn your trust.',
            ],
        ],
    ],

    'md_message' => [
        'eyebrow' => 'Message from our Managing Director',
        'name' => 'Juwel',
        'title' => 'Managing Director, Bangladesh Office',
        'photo' => 'images/teams/juwel-md.png',
        'heading' => 'Building quality from the source',
        'body' => [
            'Welcome to our Bangladesh office, where much of the work behind every B.Fern Apparel order comes together. Our team here coordinates sourcing, production follow-up, and quality control with the factories and partners who bring each shipment to life.',
            'Every inspection, every conversation, and every detail we check is part of a simple promise: what we ship should be exactly what our buyers expect. I am proud of the care our people bring to that promise each day.',
            'To our partners and customers, thank you for trusting us. We will keep investing in our people, in better processes, and in the relationships that make this work possible.',
        ],
    ],

    'years_of_experience' => '20+',

    'brands_count' => '50',

    'stats' => [
        ['value' => '20+', 'label' => 'Years in the apparel market'],
        ['value' => '50', 'label' => 'Brands under agreement'],
        ['value' => '7', 'label' => 'International offices'],
        ['value' => '3', 'label' => 'U.S. locations'],
    ],

    'product_categories' => [
        'Men\'s Apparel',
        'Women\'s Apparel',
        'Children\'s Apparel',
        'Knit Garments',
        'Woven Garments',
    ],

    /*
    |--------------------------------------------------------------------------
    | Locations
    |--------------------------------------------------------------------------
    */

    'international_offices' => [
        ['country' => 'Vietnam', 'region' => 'Asia'],
        ['country' => 'Indonesia', 'region' => 'Asia'],
        ['country' => 'Cambodia', 'region' => 'Asia'],
        ['country' => 'Bangladesh', 'region' => 'Asia'],
        ['country' => 'Egypt', 'region' => 'North Africa'],
        ['country' => 'Jordan', 'region' => 'Middle East'],
        ['country' => 'Kenya', 'region' => 'Africa'],
    ],

    'us_locations' => [
        [
            'city' => 'New York, NY',
            'type' => 'Showroom',
            'address' => '525 Seventh Avenue',
            'description' => 'Our Manhattan showroom, where buyers review merchandise and meet with our team.',
        ],
        [
            'city' => 'Brooklyn, NY',
            'type' => 'Office',
            'address' => null,
            'description' => 'Supporting day-to-day operations and customer relationships.',
        ],
        [
            'city' => 'Edison, NJ',
            'type' => 'Office & Warehouse',
            'address' => null,
            'description' => 'Offices and warehousing for merchandise handling and logistics.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact
    |--------------------------------------------------------------------------
    |
    | Update these values (or set them in .env) with the live contact
    | details before launch.
    |
    */

    'contact' => [
        'email' => env('B_FERN_CONTACT_EMAIL', 'info@bfernapparel.com'),
        'phone' => env('B_FERN_CONTACT_PHONE'),
        'showroom_address' => '525 Seventh Avenue, New York, NY',
        'subjects' => [
            'buying' => 'Buying merchandise',
            'liquidation' => 'Liquidation & closeouts',
            'brand' => 'Brand partnership',
            'general' => 'General inquiry',
            'other' => 'Other',
        ],
    ],

    'social' => [
        'linkedin' => env('B_FERN_LINKEDIN_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Access
    |--------------------------------------------------------------------------
    |
    | Credentials used by the admin seeder. Update these (or set them in
    | .env) and re-run: php artisan db:seed --class=AdminUserSeeder
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'B.Fern Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@bfernapparel.com'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],

];
