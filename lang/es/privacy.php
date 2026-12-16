<?php

/*
 * "Lo que hacemos en la práctica" on /privacidade, in Spanish. Each line is a guarantee
 * the code enforces and a test checks; the numbers come from the code (CodePrivacyPractices).
 */

return [
    'title' => 'Lo que hacemos en la práctica',
    'practices' => [
        'Las fotos de los relatos pierden todos los metadatos (ubicación GPS, fecha, modelo de la cámara) antes de guardarse en el servidor. El punto en el mapa lo eliges tú.',
        'Mientras un relato está en revisión, las fotos solo se abren con un enlace que vale :minutes minutos, y solo para ti y para la moderación.',
        'En público solo aparece tu apodo. Tu nombre y tu correo nunca se muestran.',
        'De Google guardamos solo el nombre, el correo, la foto de perfil y el identificador de la cuenta, y pedimos solo los permisos :scopes.',
        'Los datos de la tarjeta van de tu navegador directo a PayPal y nunca pasan por nuestro servidor.',
        'Cada consentimiento (términos, publicación de relato, Avísame y listado de aliados) queda registrado con versión, fecha, IP y navegador. Si los términos cambian, te pedimos que los aceptes de nuevo.',
        'La comunidad es para personas de 16 años o más. Lo confirmas marcando una casilla, sin dar tu fecha de nacimiento.',
        'Cada correo del Avísame y de la colaboración trae un enlace para darte de baja, sin iniciar sesión. Al darte de baja, se borran los datos de la suscripción y el consentimiento queda marcado como retirado.',
        'En Mi cuenta descargas todos tus datos (perfil, relatos, pedidos, suscripciones y consentimientos) y puedes eliminar la cuenta cuando quieras.',
        'Al eliminar la cuenta, los relatos y las fotos se borran en el acto. Los pedidos pagados se guardan durante :years años después del pago, sin tu nombre ni tu contacto, porque lo exige la ley fiscal; después se borran.',
        'Los pedidos pagados de quien no eliminó la cuenta, o de quien compró sin cuenta, también se guardan :years años después del pago; luego pierden el nombre, el contacto, el CPF y la dirección, y solo quedan el número, los artículos, los montos, la ciudad y el estado.',
        'Una cuenta que pasa :inactiveYears años sin iniciar sesión se anonimiza, no se elimina. Te avisamos por correo :noticeDays días antes, y basta con entrar para conservarla. Los relatos publicados siguen en el Libro con tu apodo.',
        'No usamos cookies de terceros ni anuncios. El sitio solo crea la cookie de sesión y la de protección de formularios; el conteo de visitas se hace sin cookies, en un servidor propio.',
        'Los registros de acceso del servidor se guardan como máximo :months meses.',
    ],
];
