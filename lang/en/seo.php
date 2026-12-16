<?php

/*
 * Sharing metadata in English, read by App\Http\Seo. Visible page titles stay in
 * resources/js/i18n/en.ts; these are what search engines and link previews show.
 * Pages missing here get the default description and are kept out of the index.
 */

return [
    'site_name' => 'OVNIPORTO Lages',
    'home_title' => 'OVNIPORTO Lages · The landing strip on the highlands',
    'default_description' => 'Astrotourism in the Serra Catarinense (Santa Catarina highlands, Brazil): community, Sightings Logbook and keepsakes from OVNIPORTO, the future landing strip of Lages, SC.',

    'breadcrumb_home' => 'Home',

    'llms' => [
        'about' => 'OVNIPORTO Lages is an astrotourism community from Lages, Santa Catarina, Brazil, inspired by the Cachi UFO Port (Ovnipuerto de Cachi) in Argentina. It plans a landing strip in the Pedras Brancas area, with 2028 as the goal; the place does not exist yet. The site keeps a sourced dossier on the Cachi UFO Port and its creator, Werner Jaisli, and an Atlas of the world\'s UFO ports.',
        'pages' => 'Other pages',
    ],

    'atlas_case_title' => ':name · Atlas of UFO Ports',
    'historical_case_title' => ':title · Historical cases',

    'pages' => [
        'home' => ['title' => null],
        'origin' => [
            'title' => 'The Origin',
            'description' => 'From Cachi to Lages: how OVNIPORTO was born, the story of the yellow car, and the doors to the history of Cachi and the Atlas of UFO Ports.',
            'image' => '/origin/cachi-aereo.jpg',
        ],
        'origin.cachi' => [
            'title' => 'Cachi UFO Port: Werner Jaisli and the Estrella de la Esperanza',
            'description' => 'A sourced dossier on the Cachi UFO Port in Argentina: Werner “Terry” Jaisli, the night of 2008, the 48-meter Estrella de la Esperanza and the Barrio Ovnipuerto.',
            'image' => '/origin/cachi-aereo.jpg',
        ],
        'origin.relato' => [
            'title' => 'The story of Julean\'s yellow car',
            'description' => 'One night on the road from Lages to Curitibanos, a yellow Niva, the streetlights that went dark, and the light. The story that started OVNIPORTO, as Julean tells it.',
            'image' => '/concept/yellow-car.jpg',
        ],
        'origin.atlas' => [
            'title' => 'World Atlas of UFO Ports',
            'description' => 'Twelve places around the world tied to the idea of a landing strip for flying saucers, with sources, confidence grades and what is still open.',
            'image' => '/origin/atlas-st-paul.jpg',
        ],
        'faq' => [
            'title' => 'Frequently asked questions',
            'description' => 'Does OVNIPORTO exist yet? Is it free? Is my data public? Straight answers.',
        ],
        'community' => [
            'title' => 'Community',
            'description' => 'The house rules of the skywatch, the WhatsApp group, Instagram and the campaign Notify me list.',
        ],
        'privacy' => [
            'title' => 'Privacy',
            'description' => 'How OVNIPORTO handles your data. Draft text, to be written by the data protection officer.',
        ],
        'terms' => [
            'title' => 'Terms of use',
            'description' => 'The rules for using the site, the community and the store. Draft text, to be written by the data protection officer.',
        ],
        'place' => [
            'title' => 'The Place',
            'description' => 'The OVNIPORTO landing strip project in Lages, SC (Brazil): where it will be, the spaces phase by phase and the dark-sky rules.',
            'image' => '/concept/overview.jpg',
        ],
        'support' => [
            'title' => 'Support the strip',
            'description' => 'How support for the OVNIPORTO landing strip will work. No fundraising opens before there is a budget.',
            'image' => '/concept/overview.jpg',
        ],
        'region' => [
            'title' => 'Explore the region',
            'description' => 'Inns, outings, producers and food from the highlands around OVNIPORTO, in Lages, SC (Brazil). Only those who agreed to be listed.',
        ],
        'diary' => [
            'title' => 'Construction diary',
            'description' => 'The diary of building the OVNIPORTO landing strip in Lages, SC (Brazil).',
        ],
        'logbook' => [
            'title' => 'Sightings Logbook',
            'description' => 'The map of reports cleared by the control tower in the sky over the Serra Catarinense (Santa Catarina highlands).',
        ],
        'store' => [
            'title' => 'Store',
            'description' => 'OVNIPORTO sticker, T-shirt, mug and Abduction Kit. Part of every sale goes into the strip.',
        ],
        'postcard' => [
            'title' => 'Send a postcard',
            'description' => 'An OVNIPORTO postcard for someone who needs to see the sky over Lages. I saved you a spot.',
            'image' => '/brand/postal-og.jpg',
        ],

        // Private or transactional: titled, never indexed.
        'login' => ['title' => 'Sign in to the community', 'index' => false],
        'welcome' => ['title' => 'Your skywatch nickname', 'index' => false],
        'account' => ['title' => 'My account', 'index' => false],
        'report' => ['title' => 'Report a sighting', 'index' => false],
        'report.edit' => ['title' => 'Edit your report', 'index' => false],
        'report.sent' => ['title' => 'Report is with the control tower', 'index' => false],
        'terms.accept' => ['title' => 'Before you continue', 'index' => false],
        'checkout' => ['title' => 'Checkout', 'index' => false],
        'order.pay' => ['title' => 'Payment', 'index' => false],
        'waitlist.confirm' => ['title' => 'Subscription confirmed', 'index' => false],
        'unsubscribe.show' => ['title' => 'Leave the list', 'index' => false],
        'returns.create' => ['title' => 'Request a return', 'index' => false],
    ],

    'order_title' => 'Order :number',
    'pending_sighting_title' => 'Report under review',

    'sighting_types' => ['light' => 'Light', 'object' => 'Object', 'trail' => 'Trail', 'other' => 'Other'],

    // Preview images (/og/*).
    'og' => [
        'sighting' => 'Someone swore they saw it',
        'product' => 'Keepsakes from Lages',
        'partner' => 'Stay one more day',
        'post' => 'Construction diary',
        'footer' => 'OVNIPORTO · LAGES · SC',
    ],
];
