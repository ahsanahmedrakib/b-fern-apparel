<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Product Categories
    |--------------------------------------------------------------------------
    |
    | Default content for the products table. On a fresh database these are
    | seeded once (see ProductSeedService); after that, products and their
    | gallery images are managed from the admin panel. Gallery images live in
    | public/images/products.
    |
    */

    'categories' => [

        'denim' => [
            'name' => 'Denim',
            'heading' => 'Denim programs built for volume and consistency',
            'tagline' => 'From classic five-pocket jeans to trucker jackets and skirts, our denim range covers the washes, fits, and finishes buyers ask for most.',
            'meta_description' => 'Denim apparel for men, women, and children — jeans, jackets, skirts, and shorts across multiple washes, fits, and finishes.',
            'overview_heading' => 'Denim that moves across markets',
            'description' => [
                'Denim is one of the most consistent parts of our apparel business. We handle full programs across men\'s, women\'s, and children\'s categories, from classic five-pocket jeans and shorts to trucker jackets, skirts, and overalls.',
                'Our range covers the finishes buyers rely on — rinse, stone, enzyme, acid, and clean indigo — alongside stretch and rigid constructions in cotton and cotton blends. Each program is checked for consistent wash, fit, and sizing before it moves.',
                'Because denim travels well and sells across seasons, it is a dependable category for retailers and wholesalers alike. We help partners build assortments that match their market, their price points, and their customer.',
            ],
            'highlights' => [
                'Men\'s, women\'s, and children\'s denim',
                'Multiple washes and finishes',
                'Bottoms, jackets, skirts, and shorts',
                'Rigid and stretch constructions',
                'Authorized brand programs',
            ],
            'specs' => [
                ['label' => 'Fabrics', 'value' => '100% cotton, stretch, cotton blends'],
                ['label' => 'Washes', 'value' => 'Rinse, stone, enzyme, acid'],
                ['label' => 'Fits', 'value' => 'Straight, skinny, wide leg, bootcut'],
                ['label' => 'Sizes', 'value' => 'Full men\'s, women\'s, and kids\' runs'],
            ],
            'gallery' => [
                ['file' => 'images/products/denim/01.jpg', 'alt' => 'Close-up of denim jeans with zipper fly'],
                ['file' => 'images/products/denim/02.jpg', 'alt' => 'Blue denim fabric texture close-up'],
                ['file' => 'images/products/denim/03.jpg', 'alt' => 'Blue denim jeans pocket detail'],
                ['file' => 'images/products/denim/04.jpg', 'alt' => 'Embroidered patch on denim fabric'],
                ['file' => 'images/products/denim/05.jpg', 'alt' => 'Rack of denim jeans in a showroom'],
                ['file' => 'images/products/denim/06.jpg', 'alt' => 'Man wearing a blue denim jacket'],
                ['file' => 'images/products/denim/denim-1.jpeg', 'alt' => 'Close-up of a Wrangler Riggs Workwear denim label and button'],
                ['file' => 'images/products/denim/denim-2.jpeg', 'alt' => 'Back view of rigid Wrangler jeans laid flat'],
                ['file' => 'images/products/denim/denim-3.jpeg', 'alt' => 'Stack of folded Wrangler jeans in assorted washes'],
                ['file' => 'images/products/denim/denim-4.jpeg', 'alt' => 'Wrangler workwear twill pant waistband with brand label'],
                ['file' => 'images/products/denim/denim-5.jpeg', 'alt' => 'Assorted Wrangler jeans stacked to show leather waist patches'],
                ['file' => 'images/products/denim/denim-6.jpeg', 'alt' => 'Close-up of a Wrangler Authentics jeans label'],
                ['file' => 'images/products/denim/denim-7.jpeg', 'alt' => 'Selection of denim jeans in varied washes laid out'],
                ['file' => 'images/products/denim/denim-8.jpeg', 'alt' => 'Brown denim Wrangler label close-up'],
            ],
        ],

        'sweater' => [
            'name' => 'Sweater',
            'heading' => 'Soft knitwear for every season',
            'tagline' => 'Pullovers, cardigans, and crew necks in cotton, acrylic, and wool blends — finished for comfort and built for repeat programs.',
            'meta_description' => 'Sweaters and knitwear for men, women, and children — pullovers, cardigans, crew necks, and turtlenecks in soft yarn blends.',
            'overview_heading' => 'Knitwear that feels as good as it sells',
            'description' => [
                'Our sweater and knitwear programs cover the silhouettes that anchor a season: crew necks, V-necks, turtlenecks, button-front cardigans, and relaxed pullovers for men, women, and children.',
                'We work across cotton, acrylic, and wool blends, with gauges and finishes selected for softness, shape retention, and easy care. Ribbed cuffs and hems, jacquard patterns, and simple color-blocking are all part of the range.',
                'Sweaters are a category where hand-feel and consistency matter. We focus on both, so partners can build seasonal assortments that look good on the shelf and hold up in the wash.',
            ],
            'highlights' => [
                'Pullovers, cardigans, and turtlenecks',
                'Cotton, acrylic, and wool blends',
                'Men\'s, women\'s, and children\'s sizing',
                'Ribbed trims and jacquard patterns',
                'Seasonal and basics programs',
            ],
            'specs' => [
                ['label' => 'Yarns', 'value' => 'Cotton, acrylic, wool blends'],
                ['label' => 'Gauges', 'value' => 'Fine gauge to chunky knits'],
                ['label' => 'Styles', 'value' => 'Crew, V-neck, turtleneck, cardigan'],
                ['label' => 'Trims', 'value' => 'Ribbed cuffs, hems, and collars'],
            ],
            'gallery' => [
                ['file' => 'images/products/sweater/01.jpg', 'alt' => 'Woman wearing a soft gray knit sweater'],
                ['file' => 'images/products/sweater/02.jpg', 'alt' => 'Close-up of a gray knit sweater'],
                ['file' => 'images/products/sweater/03.jpg', 'alt' => 'Cream knit sweater on a wooden surface'],
                ['file' => 'images/products/sweater/04.jpg', 'alt' => 'Close-up of a striped knit sweater'],
                ['file' => 'images/products/sweater/05.jpg', 'alt' => 'Person wearing a patterned knit sweater'],
                ['file' => 'images/products/sweater/06.jpg', 'alt' => 'Zigzag patterned knitted sweater fabric'],
                ['file' => 'images/products/sweater/sweater-1.jpeg', 'alt' => 'Man wearing a dark green ribbed raglan crew-neck sweater'],
                ['file' => 'images/products/sweater/sweater-2.jpeg', 'alt' => 'Green ribbed crew-neck sweater flat lay'],
                ['file' => 'images/products/sweater/sweater-3.jpeg', 'alt' => 'Close-up of a green ribbed sweater with an Old Navy label'],
                ['file' => 'images/products/sweater/sweater-4.jpeg', 'alt' => 'Stack of folded ribbed crew-neck sweaters in assorted colors'],
                ['file' => 'images/products/sweater/sweater-5.jpeg', 'alt' => 'Close-up of a cream ribbed sweater with an Old Navy label'],
                ['file' => 'images/products/sweater/sweater-6.jpeg', 'alt' => 'Dark green ribbed crew-neck sweater laid flat'],
            ],
        ],

        'knit' => [
            'name' => 'Knit',
            'heading' => 'Knit garments across every category',
            'tagline' => 'Jersey, fleece, rib, and interlock programs for men\'s, women\'s, and children\'s everyday apparel.',
            'meta_description' => 'Knit apparel including jersey, fleece, rib, and interlock garments for men, women, and children across everyday categories.',
            'overview_heading' => 'Knit construction, end to end',
            'description' => [
                'Knit is the backbone of everyday apparel. We handle single jersey, double jersey, rib, interlock, and fleece programs spanning t-shirts, polos, activewear, loungewear, and children\'s basics.',
                'Our knit programs cover the details that define quality: fabric weight, hand-feel, shrinkage control, stitch consistency, and dependable color matching across a run. We work with the constructions that suit each market and price point.',
                'Whether the need is a core basics program or a seasonal drop, knit garments give partners flexibility in styling, decoration, and fit across men\'s, women\'s, and children\'s lines.',
            ],
            'highlights' => [
                'Single and double jersey',
                'Rib, interlock, and fleece',
                'T-shirts, polos, and loungewear',
                'Men\'s, women\'s, and children\'s',
                'Core basics and seasonal drops',
            ],
            'specs' => [
                ['label' => 'Constructions', 'value' => 'Jersey, rib, interlock, fleece'],
                ['label' => 'Weights', 'value' => 'Lightweight to heavy fleece'],
                ['label' => 'Finishes', 'value' => 'Piece dye, yarn dye, prints'],
                ['label' => 'Decoration', 'value' => 'Screen, embroidery, heat transfer'],
            ],
            'gallery' => [
                ['file' => 'images/products/knit/01.jpg', 'alt' => 'Stockinette knit stitch texture'],
                ['file' => 'images/products/knit/02.jpg', 'alt' => 'Funnel neck knit collar detail'],
                ['file' => 'images/products/knit/03.jpg', 'alt' => 'Knitted fabric texture close-up'],
                ['file' => 'images/products/knit/04.jpg', 'alt' => 'Colorful hand-knit wool fabric'],
                ['file' => 'images/products/knit/05.jpg', 'alt' => 'Maroon knit fabric detail'],
                ['file' => 'images/products/knit/06.jpg', 'alt' => 'Folded purple and gray knit sweater'],
            ],
        ],

        'woven' => [
            'name' => 'Woven',
            'heading' => 'Woven garments with structure and finish',
            'tagline' => 'Shirting, bottoms, dresses, and outerwear in poplin, twill, linen blends, and corduroy.',
            'meta_description' => 'Woven apparel including shirting, bottoms, dresses, and outerwear in poplin, twill, linen blends, and corduroy.',
            'overview_heading' => 'Woven programs built on detail',
            'description' => [
                'Woven garments bring structure to an assortment. Our programs cover button-down shirting, trousers, shorts, dresses, jumpsuits, and lightweight outerwear for men, women, and children.',
                'We work across cotton poplin, twill, linen blends, corduroy, and other woven fabrics, with attention to seams, collars, closures, and finishing. Pattern accuracy and consistent grading are central to every program.',
                'Woven construction rewards good manufacturing, and that is where our experience shows. Partners rely on us for pieces that hold their shape, sit well, and stand up to everyday wear.',
            ],
            'highlights' => [
                'Shirting, bottoms, dresses, and outerwear',
                'Poplin, twill, linen blends, corduroy',
                'Men\'s, women\'s, and children\'s',
                'Structured cuts and clean finishing',
                'Seasonal and core programs',
            ],
            'specs' => [
                ['label' => 'Fabrics', 'value' => 'Poplin, twill, linen blends, corduroy'],
                ['label' => 'Categories', 'value' => 'Shirts, bottoms, dresses, outerwear'],
                ['label' => 'Details', 'value' => 'Collars, cuffs, pockets, closures'],
                ['label' => 'Finishing', 'value' => 'Washed, garment dyed, pressed'],
            ],
            'gallery' => [
                ['file' => 'images/products/woven/01.jpg', 'alt' => 'Dark brown woven linen fabric texture'],
                ['file' => 'images/products/woven/02.jpg', 'alt' => 'Blue striped woven sleeveless top'],
                ['file' => 'images/products/woven/03.jpg', 'alt' => 'Red and black striped woven fabric strips'],
                ['file' => 'images/products/woven/04.jpg', 'alt' => 'Spools of colored yarn for weaving'],
                ['file' => 'images/products/woven/05.jpg', 'alt' => 'Cream woven textile with floral embroidery'],
                ['file' => 'images/products/woven/06.jpg', 'alt' => 'Colorful striped woven textile'],
                ['file' => 'images/products/woven/woven-1.png', 'alt' => 'Blue and white gingham check shirt with care label'],
                ['file' => 'images/products/woven/woven-2.png', 'alt' => 'Wrangler blue gingham shirt with warranty and price tags'],
                ['file' => 'images/products/woven/woven-3.png', 'alt' => 'Wrangler classic fit blue plaid long-sleeve shirt'],
                ['file' => 'images/products/woven/woven-4.jfif', 'alt' => 'Selection of Wrangler plaid, check, and denim shirts'],
            ],
        ],

    ],

];
