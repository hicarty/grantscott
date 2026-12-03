<?php

/*
|--------------------------------------------------------------------------
| Model Portfolio
|--------------------------------------------------------------------------
|
| Content for the /model section, migrated from havel-model.vercel.app.
| Categories are listed in navigation order; clients are listed in the
| order they appear within their category. Each post is an Instagram
| shortcode (the part after instagram.com/p/).
|
*/

return [

    'name' => 'Haven Carty',

    'role' => 'Model',

    'description' => 'Haven Carty is a model specialising in suits, knitwear and e-commerce, working with tailoring and knitwear brands and online retailers.',

    'tagline' => 'Suits · Knitwear · E-commerce',

    'email' => 'hi@havencarty.com',

    'categories' => [
        'suits' => ['title' => 'Suits & Tailoring', 'nav' => 'Suits'],
        'knitwear' => ['title' => 'Knitwear', 'nav' => 'Knitwear'],
        'e-commerce' => ['title' => 'E-Commerce', 'nav' => 'E-Commerce'],
        'editorial' => ['title' => 'Editorial & Runway', 'nav' => 'Editorial'],
    ],

    'clients' => [
        'katchi-blazers' => [
            'name' => 'Katchi Blazers',
            'category' => 'suits',
            'posts' => ['BsQtBk0HDxZ'],
        ],
        'ankara-styles' => [
            'name' => 'Ankara Styles',
            'category' => 'suits',
            'posts' => ['BsV64q3HHZx'],
        ],
        'adebayo-jones' => [
            'name' => 'Adebayo Jones',
            'category' => 'suits',
            'posts' => [],
        ],
        'john-smedley' => [
            'name' => 'John Smedley',
            'category' => 'knitwear',
            'posts' => [],
        ],
        'mars-knitwear' => [
            'name' => 'MARS Knitwear',
            'category' => 'knitwear',
            'posts' => [],
        ],
        'all-riot' => [
            'name' => 'All Riot',
            'category' => 'e-commerce',
            'posts' => ['Bv6ssp5hNHl', 'Bv1k0z6hpA1', 'BoUkXeUg4Bo'],
        ],
        'big-wide-grin' => [
            'name' => 'Big Wide Grin',
            'category' => 'e-commerce',
            'posts' => ['CpskusEodW6', 'Cj02Zy_Igea', 'CiTAN50Ill7'],
        ],
        'travel' => [
            'name' => 'Travel',
            'category' => 'e-commerce',
            'posts' => ['C51FNo6o_2d'],
        ],
        'elahvi' => [
            'name' => 'Elahvi',
            'category' => 'e-commerce',
            'posts' => ['CNHvzCAgmZf'],
        ],
        'truth' => [
            'name' => 'Truth',
            'category' => 'e-commerce',
            'posts' => [],
        ],
        'positiva-dye' => [
            'name' => 'Positiva Dye',
            'category' => 'e-commerce',
            'posts' => [],
        ],
        'london-fashion-bikers-runway' => [
            'name' => 'London Fashion Bikers Runway',
            'category' => 'editorial',
            'posts' => ['DZeflujiEds'],
        ],
        'ethan-luke-eardley' => [
            'name' => 'Ethan Luke Eardley',
            'category' => 'editorial',
            'posts' => ['BozZQ4fhPrb'],
        ],
    ],

];
