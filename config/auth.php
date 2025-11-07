<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | Opsi default untuk authentication. Kita menggunakan guard "compro" karena
    | kamu memakai model ComproUser sebagai user utama.
    |
    */

    'defaults' => [
        'guard' => 'compro',
        'passwords' => 'compro_users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Guard menentukan bagaimana user diautentikasi. Kita menggunakan
    | "session" driver karena autentikasi berbasis web (bukan API).
    |
    */

    'guards' => [
        'compro' => [
            'driver' => 'session',
            'provider' => 'compro_users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Provider mendefinisikan bagaimana data user diambil dari database.
    | Di sini kita hanya menggunakan model ComproUser.
    |
    */

    'providers' => [
        'compro_users' => [
            'driver' => 'eloquent',
            'model' => App\Models\ComproUser::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Reset Settings
    |--------------------------------------------------------------------------
    |
    | Konfigurasi reset password untuk user Compro.
    |
    */

    'passwords' => [
        'compro_users' => [
            'provider' => 'compro_users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Waktu dalam detik sebelum sesi konfirmasi password kadaluarsa.
    |
    */

    'password_timeout' => 10800,

];
