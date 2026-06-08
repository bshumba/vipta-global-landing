<?php

return [
    'brand_name' => 'Vipta Global',
    'whatsapp_number' => '+12402779367',
    'whatsapp_link' => 'https://wa.me/12402779367',
    'email' => 'info@viptaglobal.com',
    'warehouse_address' => '101 Tiger Way, Boonsboro, MD 21713.',

    'services' => [
        [
            'title' => 'Air Freight',
            'description' => 'Fast weekly flights from Maryland to Harare. Most items arrive within 7-10 days.',
            'icon' => 'fa-plane-departure',
        ],
        [
            'title' => 'Consolidation',
            'description' => 'We combine multiple orders into one package to help you save on shipping costs.',
            'icon' => 'fa-boxes-stacked',
        ],
        [
            'title' => 'Personal Shopping',
            'description' => 'Want to buy from a store that does not accept your card? We can buy it for you.',
            'icon' => 'fa-cart-shopping',
        ],
    ],

    'rates' => [
        ['item' => 'High end Phones (iphones, Samsung, Google-pixels)', 'rate' => '$50 / unit', 'note' => ''],
        ['item' => 'Other General Phones', 'rate' => '$35 + / unit', 'note' => ''],
        ['item' => 'MacBook / Laptops', 'rate' => 'From $21 or $23 per Kg + Extra $15', 'note' => 'Based on weight'],
        ['item' => 'Other General Laptops (Dell, HP, etc)', 'rate' => 'From $21 or $23 per Kg + Extra $10', 'note' => 'Based on weight'],
        ['item' => 'General Goods (above 5Kgs)', 'rate' => '$21 / kg', 'note' => 'Min charge 5kg'],
        ['item' => 'General Goods (below 5Kgs)', 'rate' => '$23 / kg', 'note' => 'Min charge 1kg'],
        ['item' => 'TVs (all brands)', 'rate' => '$35 / kg', 'note' => ''],
    ],

    'categories' => [
        ['name' => 'Electronics', 'icon' => 'fa-laptop'],
        ['name' => 'Fashion & Beauty', 'icon' => 'fa-shirt'],
        ['name' => 'General Goods', 'icon' => 'fa-box-open'],
        ['name' => 'Car Parts', 'icon' => 'fa-car-side'],
    ],

    'faqs' => [
        [
            'question' => 'How long does shipping take?',
            'answer' => 'Once your item reaches our Maryland warehouse, it typically takes 7 to 14 working days to arrive in Harare.',
        ],
        [
            'question' => 'Where do I collect my items?',
            'answer' => 'Items are collected at our safe and secure warehouse in Harare. Warehouse2, New Cargo Village, R.G Mugabe Int Airport, Harare.',
        ],
        [
            'question' => 'What is your USA warehouse address?',
            'answer' => 'Our dedicated USA warehouse is located at: 101 Tiger Way, Boonsboro, MD 21713.',
        ],
    ],

    'testimonials' => [
        [
            'author' => 'Tapiwa M.',
            'location' => 'Harare',
            'content' => 'Best shipping service I have used! My iPhone 15 arrived in perfect condition within 8 days. Very professional.',
            'rating' => 5,
        ],
        [
            'author' => 'Sarah K.',
            'location' => 'Bulawayo',
            'content' => 'Vipta Global made shopping on Amazon so easy. Their consolidation saved me $40 on shipping fees.',
            'rating' => 5,
        ],
        [
            'author' => 'James C.',
            'location' => 'Gweru',
            'content' => 'Reliable and trustworthy. They handled my car engine parts with great care. Highly recommended.',
            'rating' => 5,
        ],
    ],

    'restricted_items' => [
        [
            'name' => 'Firearms',
            'category' => 'prohibited',
            'reason' => 'Firearms and firearm components are prohibited due to international aviation and customs regulations.',
            'icon' => 'fa-gun',
        ],
        [
            'name' => 'Perfumes',
            'category' => 'restricted',
            'reason' => 'Perfumes often contain flammable alcohol-based substances that are restricted during air transport.',
            'icon' => 'fa-spray-can-sparkles',
        ],
        [
            'name' => 'Medicines & Supplements',
            'category' => 'restricted',
            'reason' => 'Certain medicines and supplements require special documentation, approvals, or may be prohibited by destination country regulations.',
            'icon' => 'fa-pills',
        ],
        [
            'name' => 'Adult Toys',
            'category' => 'prohibited',
            'reason' => 'Adult products may be restricted by customs regulations and import laws in destiny countries.',
            'icon' => 'fa-box',
        ],
        [
            'name' => 'Alcohol',
            'category' => 'restricted',
            'reason' => 'Alcoholic beverages are subject to strict airline, customs, and hazardous goods regulations.',
            'icon' => 'fa-wine-bottle',
        ],
        [
            'name' => 'Lighters',
            'category' => 'restricted',
            'reason' => 'Lighters contain flammable materials and are generally prohibited from air freight shipments.',
            'icon' => 'fa-fire',
        ],
        [
            'name' => 'Spray Cans',
            'category' => 'prohibited',
            'reason' => 'Aerosol spray cans are pressurized containers and are classified as dangerous goods for air transport.',
            'icon' => 'fa-spray-can',
        ],
        [
            'name' => 'Drones',
            'category' => 'prohibited',
            'reason' => 'Drones often contain lithium batteries and may require special handling and approval before shipment.',
            'icon' => 'fa-helicopter',
        ],
        [
            'name' => 'Lithium Batteries',
            'category' => 'restricted',
            'reason' => 'Items with lithium batteries must be labelled correctly and declared to the airline.',
            'icon' => 'fa-battery-full',
        ],
        [
            'name' => 'Perfumes',
            'category' => 'restricted',
            'reason' => 'Limited to 100ml per package for air freight safety.',
            'icon' => 'fa-spray-can',
        ],
        [
            'name' => 'Explosives',
            'category' => 'prohibited',
            'reason' => 'Illegal to transport. Includes fireworks and ammunition.',
            'icon' => 'fa-bomb',
        ],
        [
            'name' => 'Currency / Cash',
            'category' => 'prohibited',
            'reason' => 'Legal and security restrictions.',
            'icon' => 'fa-money-bill-1',
        ],
        [
            'name' => 'Drugs / Illegal Substances',
            'category' => 'prohibited',
            'reason' => 'Strict legal prohibition.',
            'icon' => 'fa-pills',
        ],
    ],
];
