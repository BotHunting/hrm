<?php
declare(strict_types=1);
// Konfigurasi aplikasi
return [
    'name'      => 'SIM HRM - CV. Saksana Antakara',
    'env'       => getenv('APP_ENV') ?: 'production',
    'debug'     => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),
    'timezone'  => 'Asia/Jakarta',
    'base_url'  => rtrim(getenv('APP_URL') ?: '', '/'),
];
