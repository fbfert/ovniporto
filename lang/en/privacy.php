<?php

/*
 * "What we actually do" on /privacidade, in English. Each line is a guarantee the code
 * enforces and a test checks; the numbers come from the code (CodePrivacyPractices).
 */

return [
    'title' => 'What we actually do',
    'practices' => [
        'Report photos lose all their metadata (GPS location, date, camera model) before they are saved on the server. You choose the point on the map.',
        'While a report is under review, its photos only open through a link that lasts :minutes minutes, and only for you and the moderators.',
        'Only your nickname appears in public. Your name and email are never shown.',
        'From Google we keep only your name, email, profile photo and account ID, and we ask only for the :scopes permissions.',
        'Card details go from your browser straight to PayPal and never pass through our server.',
        'Every consent (terms, report publication, Notify me and partner listing) is recorded with version, date, IP address and browser. If the terms change, we ask you to accept them again.',
        'The community is for people 16 and older. You confirm it by checking a box, without giving your date of birth.',
        'Every Notify me and collaboration email includes a link to unsubscribe, no sign-in needed. When you unsubscribe, the signup data is erased and the consent is marked as withdrawn.',
        'In My account you can download all your data (profile, reports, orders, signups and consents) and delete your account whenever you want.',
        'When you delete your account, reports and photos are erased right away. Paid orders are kept for :years years after payment, without your name or contact details, because Brazilian tax law requires it; after that they are erased.',
        'Paid orders from people who did not delete their account, or who bought without one, are also kept for :years years after payment; after that they lose name, contact details, CPF and address, and only the number, items, amounts, city and state remain.',
        'An account that goes :inactiveYears years without signing in is anonymized, not deleted. We email you :noticeDays days before, and signing in is all it takes to keep the account. Published reports stay in the Logbook under your nickname.',
        'We use no third-party cookies and no ads. The site only sets the session cookie and the form-protection cookie; visits are counted without cookies, on our own server.',
        'Server access logs are kept for :months months at most.',
    ],
];
