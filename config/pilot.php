<?php

/*
|--------------------------------------------------------------------------
| Akun Pilot
|--------------------------------------------------------------------------
|
| Dipakai oleh Database\Seeders\AccountSeeder untuk membuat akun login
| barbershop pilot. Isi nilainya di .env, jangan di file ini.
| Lewat config (bukan env() langsung di seeder) supaya tetap terbaca
| setelah `php artisan config:cache` di production.
|
| Password boleh dikosongkan: seeder akan membuat password acak dan
| menampilkannya SEKALI di terminal.
|
*/

return [
    'accounts' => [
        'superadmin' => [
            'name' => env('PILOT_SUPERADMIN_NAME'),
            'email' => env('PILOT_SUPERADMIN_EMAIL'),
            'password' => env('PILOT_SUPERADMIN_PASSWORD'),
        ],
        'owner' => [
            'name' => env('PILOT_OWNER_NAME'),
            'email' => env('PILOT_OWNER_EMAIL'),
            'password' => env('PILOT_OWNER_PASSWORD'),
        ],
        'kasir' => [
            'name' => env('PILOT_CASHIER_NAME'),
            'email' => env('PILOT_CASHIER_EMAIL'),
            'password' => env('PILOT_CASHIER_PASSWORD'),
        ],
    ],
];
