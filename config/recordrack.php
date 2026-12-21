<?php

$clothes = ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL'];

return [
    'demo_password' => env('RECORDRACK_DEMO_PASSWORD'),
    'genders' => ['Female', 'Male', 'Unspecified'],
    'products' => [
        'pe_shirt' => ['label' => 'P.E. shirt', 'sizes' => $clothes],
        'pe_pants' => ['label' => 'P.E. pants', 'sizes' => $clothes],
        'polo_blouse' => ['label' => 'Polo / blouse', 'sizes' => $clothes],
        'slacks_skirt' => ['label' => 'Slacks / skirt', 'sizes' => $clothes],
        'shoes' => ['label' => 'Shoes', 'sizes' => array_map('strval', range(25, 46))],
    ],
];
