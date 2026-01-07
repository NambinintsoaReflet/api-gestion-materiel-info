<?php

// return [

//     'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

//     'allowed_methods' => ['*'],

//     'allowed_origins' => [
//         'http://localhost:5173', // Ton frontend React
//         'https://gmi-hita.vercel.app/'
//     ],

//     'allowed_origins_patterns' => [],

//     'allowed_headers' => ['*'],

//     'exposed_headers' => [],

//     'max_age' => 0,

//     'supports_credentials' => true,

// ];

return [
    'paths'                    => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods'          => ['*'],
    'allowed_origins'          => ['http://localhost:5173', 'https://gmi-hita.vercel.app'], // <- URL exacte de ton front
    'allowed_origins_patterns' => [],
    'allowed_headers'          => ['*'],
    'exposed_headers'          => [],
    'max_age'                  => 0,
    'supports_credentials'     => true, // <- si tu utilises cookies ou tokens
];
