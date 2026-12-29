<?php
// Configuración base de RAM LAB. Los valores propios del servidor
// (base de datos, clave) los escribe el instalador en config/local.php.
return [
    'name' => 'RAM LAB',
    'tagline' => 'Research, Analytics & Behavioral Laboratory',
    'version' => '0.20.0',
    'timezone' => 'America/La_Paz',
    'debug' => false,
    'locale' => 'es',
    'polling' => [
        'active_ms' => 2000, // durante una ronda
        'idle_ms' => 5000, // en espera
    ],
    'participant_cookie_hours' => 12,
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => '',
        'user' => '',
        'pass' => '',
    ],
];
