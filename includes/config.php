<?php
define('SITE_NAME', 'AutoStory');
define('SITE_TAGLINE', 'Autobazar Plzeň');
define('PHONE', '+420 608 11 44 22');
define('EMAIL', 'info@autostory.cz');
define('ADDRESS', '321 00 Plzeň - Litice');
$baseUrl = './';

if (!empty($_SERVER['HTTP_HOST'])) {
    $scriptDir = trim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    $baseUrl = $scriptDir === '' ? '/' : '/' . $scriptDir . '/';
}

define('BASE_URL', $baseUrl);

$opening_hours = [
    'Pondělí' => '10:00 - 18:00',
    'Úterý' => 'ZAVŘENO',
    'Středa' => '10:00 - 18:00',
    'Čtvrtek' => '10:00 - 18:00',
    'Pátek' => 'ZAVŘENO',
    'Sobota' => '10:00 - 14:00',
    'Neděle' => 'ZAVŘENO'
];

$features = [
    [
        'icon' => 'car.png',
        'title' => 'Nabízená vozidla skutečně máme na provozovně',
    ],
    [
        'icon' => 'shield.png',
        'title' => 'Poskytujeme doživotní záruku na legální původ vozu',
    ],
    [
        'icon' => 'speedo.png',
        'title' => 'Kontrola najetých kilometrů',
    ],
    [
        'icon' => 'wrench.png',
        'title' => 'Kontrolujeme technický stav každého vozu',
    ],
    [
        'icon' => 'money.png',
        'title' => 'Nabízíme nejnižší možné ceny oproti konkurenci, nákupem u nás ušetříte',
    ],
    [
        'icon' => 'mechanic.png',
        'title' => 'Prohlídka vozu Vaším mechanikem není u nás problém',
    ]
];
