<?php

return [
    'brand_name' => 'Vipta Global',
    'whatsapp_number' => '+12402779367',
    'whatsapp_link' => 'https://wa.me/12402779367',
    'email' => 'info@viptaglobal.com',
    'warehouse_address' => '20207 Goshen Rd, Gaithersburg, MD 20879',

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
        ['item' => 'iPhone 15/14/13', 'rate' => '$50 / unit', 'note' => 'Includes basic insurance'],
        ['item' => 'MacBook / Laptops', 'rate' => 'From $80', 'note' => 'Based on value and weight'],
        ['item' => 'Clothing/Shoes', 'rate' => '$15 / kg', 'note' => 'Min charge 1kg'],
        ['item' => 'Beauty Products', 'rate' => '$18 / kg', 'note' => 'Perfumes restricted by volume'],
        ['item' => 'Household items', 'rate' => '$12 / kg', 'note' => 'Volumetric weight may apply'],
        ['item' => 'Engine Parts', 'rate' => 'Quote Basis', 'note' => 'Heavy items discount available'],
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
            'answer' => 'Once your item reaches our Maryland warehouse, it typically takes 7 to 10 working days to arrive in Harare.',
        ],
        [
            'question' => 'Do you offer insurance?',
            'answer' => 'Yes, we provide basic insurance for all items. High-value electronics such as iPhones and MacBooks have specific insurance tiers for your peace of mind.',
        ],
        [
            'question' => 'Where do I collect my items?',
            'answer' => 'Items are collected at our safe and secure collection point in Harare. We will notify you via WhatsApp as soon as your package is ready.',
        ],
        [
            'question' => 'What is your USA warehouse address?',
            'answer' => 'Our dedicated warehouse is located at: 20207 Goshen Rd, Gaithersburg, MD 20879.',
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
            'name' => 'Flammable Liquids',
            'category' => 'prohibited',
            'reason' => 'Strictly forbidden by airline safety regulations, including paint and gasoline.',
            'icon' => 'fa-fire',
        ],
        [
            'name' => 'Power Banks / Loose Batteries',
            'category' => 'restricted',
            'reason' => 'Must be shipped separately with special handling due to fire risk.',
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
