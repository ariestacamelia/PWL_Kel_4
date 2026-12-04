<?php

return [
    'whatsapp' => preg_replace('/\D/', '', (string) env('STORE_WHATSAPP', '6282311728224')),

    'timezone' => 'Asia/Jakarta',
    'hours' => [
        ['label' => 'Senin - Sabtu', 'days' => [1, 2, 3, 4, 5, 6], 'open' => '08:00', 'close' => '17:00'],
        ['label' => 'Minggu & hari libur', 'days' => [0],        'open' => null,    'close' => null],
    ],
];
