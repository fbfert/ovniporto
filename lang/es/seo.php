<?php

/*
 * Sharing metadata in Spanish, read by App\Http\Seo. Visible page titles stay in
 * resources/js/i18n/es.ts; these are what search engines and link previews show.
 * Pages missing here get the default description and are kept out of the index.
 */

return [
    'site_name' => 'OVNIPORTO Lages',
    'home_title' => 'OVNIPORTO Lages · La pista de aterrizaje del altiplano',
    'default_description' => 'Astroturismo en la Serra Catarinense (sierra de Santa Catarina, Brasil): comunidad, Libro de avistamientos y recuerdos del OVNIPORTO, la futura pista de aterrizaje de Lages, SC.',

    'breadcrumb_home' => 'Inicio',

    'llms' => [
        'about' => 'OVNIPORTO Lages es una comunidad de astroturismo de Lages, Santa Catarina, Brasil, inspirada en el Ovnipuerto de Cachi, en Argentina. Planea una pista de aterrizaje en la Localidad de Pedras Brancas, con la meta puesta en 2028; el lugar todavía no existe. El sitio mantiene un dossier con fuentes sobre el Ovnipuerto de Cachi y su creador, Werner Jaisli, y un Atlas de los ovnipuertos del mundo.',
        'pages' => 'Otras páginas',
    ],

    'atlas_case_title' => ':name · Atlas de los Ovnipuertos',
    'historical_case_title' => ':title · Casos históricos',

    'pages' => [
        'home' => ['title' => null],
        'origin' => [
            'title' => 'El origen',
            'description' => 'De Cachi a Lages: cómo nació el OVNIPORTO, el relato del auto amarillo y las puertas a la historia de Cachi y al Atlas de los Ovnipuertos.',
            'image' => '/origin/cachi-aereo.jpg',
        ],
        'origin.cachi' => [
            'title' => 'Ovnipuerto de Cachi: Werner Jaisli y la Estrella de la Esperanza',
            'description' => 'Dossier con fuentes del Ovnipuerto de Cachi, en Argentina: Werner “Terry” Jaisli, la noche de 2008, la Estrella de la Esperanza de 48 m y el Barrio Ovnipuerto.',
            'image' => '/origin/cachi-aereo.jpg',
        ],
        'origin.relato' => [
            'title' => 'El relato del auto amarillo de Julean',
            'description' => 'Una noche en la ruta de Lages a Curitibanos, un Niva amarillo, los postes de luz que se apagaron y la luz. El relato que dio origen al OVNIPORTO, contado por Julean.',
            'image' => '/concept/yellow-car.jpg',
        ],
        'origin.atlas' => [
            'title' => 'Atlas Mundial de los Ovnipuertos',
            'description' => 'Doce lugares del mundo ligados a la idea de una pista para platillos voladores, con fuentes, grado de confianza y lo que todavía sigue abierto.',
            'image' => '/origin/atlas-st-paul.jpg',
        ],
        'faq' => [
            'title' => 'Preguntas frecuentes',
            'description' => '¿El OVNIPORTO ya existe? ¿Es gratis? ¿Mis datos son públicos? Las respuestas directas.',
        ],
        'community' => [
            'title' => 'Comunidad',
            'description' => 'Las reglas de convivencia de la vigilia, el grupo de WhatsApp, el Instagram y el Avísame de la campaña.',
        ],
        'privacy' => [
            'title' => 'Privacidad',
            'description' => 'Cómo trata el OVNIPORTO tus datos. Texto en borrador, a cargo del encargado de datos.',
        ],
        'terms' => [
            'title' => 'Términos de uso',
            'description' => 'Las reglas de uso del sitio, de la comunidad y de la tienda. Texto en borrador, a cargo del encargado de datos.',
        ],
        'place' => [
            'title' => 'El lugar',
            'description' => 'El proyecto de la pista de aterrizaje del OVNIPORTO en Lages, SC (Brasil): dónde va a estar, los espacios fase por fase y las reglas del cielo oscuro.',
            'image' => '/concept/overview.jpg',
        ],
        'support' => [
            'title' => 'Apoya la pista',
            'description' => 'Cómo va a funcionar el apoyo a la pista de aterrizaje del OVNIPORTO. No se abre ninguna recaudación antes de que exista un presupuesto.',
            'image' => '/concept/overview.jpg',
        ],
        'region' => [
            'title' => 'Conoce la región',
            'description' => 'Posadas, paseos, productores y comida de la sierra alrededor del OVNIPORTO, en Lages, SC (Brasil). Solo con quienes autorizaron aparecer.',
        ],
        'diary' => [
            'title' => 'Diario de la obra',
            'description' => 'El diario de la construcción de la pista de aterrizaje del OVNIPORTO, en Lages, SC (Brasil).',
        ],
        'logbook' => [
            'title' => 'Libro de avistamientos',
            'description' => 'El mapa de los relatos aprobados por la torre de control en el cielo de la Serra Catarinense.',
        ],
        'store' => [
            'title' => 'Tienda',
            'description' => 'Sticker, camiseta, taza y Kit Abducción del OVNIPORTO. Parte de cada venta se convierte en pista.',
        ],
        'postcard' => [
            'title' => 'Envía una postal',
            'description' => 'Una postal del OVNIPORTO para enviar a quien necesita ver el cielo de Lages. Te guardé un lugar.',
            'image' => '/brand/postal-og.jpg',
        ],

        // Private or transactional: titled, never indexed.
        'login' => ['title' => 'Entrar a la comunidad', 'index' => false],
        'welcome' => ['title' => 'Tu apodo en la vigilia', 'index' => false],
        'account' => ['title' => 'Mi cuenta', 'index' => false],
        'report' => ['title' => 'Reportar avistamiento', 'index' => false],
        'report.edit' => ['title' => 'Ajustar relato', 'index' => false],
        'report.sent' => ['title' => 'Relato en la torre de control', 'index' => false],
        'terms.accept' => ['title' => 'Antes de continuar', 'index' => false],
        'checkout' => ['title' => 'Finalizar compra', 'index' => false],
        'order.pay' => ['title' => 'Pago', 'index' => false],
        'waitlist.confirm' => ['title' => 'Suscripción confirmada', 'index' => false],
        'unsubscribe.show' => ['title' => 'Salir de la lista', 'index' => false],
        'returns.create' => ['title' => 'Pedir devolución', 'index' => false],
    ],

    'order_title' => 'Pedido :number',
    'pending_sighting_title' => 'Relato en revisión',

    'sighting_types' => ['light' => 'Luz', 'object' => 'Objeto', 'trail' => 'Estela', 'other' => 'Otro'],

    // Preview images (/og/*).
    'og' => [
        'sighting' => 'Alguien juró haberlo visto',
        'product' => 'Recuerdos de Lages',
        'partner' => 'Quédate un día más',
        'post' => 'Diario de la obra',
        'footer' => 'OVNIPORTO · LAGES · SC',
    ],
];
