<?php

return [
    'name' => env('GIRITONTRO_APP_NAME', 'Kecamatan Giritontro - Sistem Layanan Terpadu'),
    'short_name' => 'Kecamatan Giritontro',
    'subtitle' => 'Sistem Layanan Terpadu',
    'regency' => 'Pemerintah Kabupaten Wonogiri',
    'address' => 'Jalan Raya Giritontro – Wonogiri 57676',
    'phone' => '(0273) 4631098',
    'fax' => '(0273) 4631098',
    'website' => 'kec.giritontro.wonogirikab.go.id',
    'website_url' => 'https://kec.giritontro.wonogirikab.go.id',
    'email' => 'kec.giritontro@gmail.com',
    'service_hours' => 'Senin–Kamis 07.30–16.00 WIB · Jumat 07.30–14.30 WIB',
    'whatsapp_admin' => env('GIRITONTRO_WHATSAPP_ADMIN', ''),
    'logo_path' => 'images/logo-wonogiri.jpg',
    'wp_api_url' => env('GIRITONTRO_WP_API_URL', 'https://kec.giritontro.wonogirikab.go.id/wp-json/wp/v2'),
    'wp_cache_minutes' => (int) env('GIRITONTRO_WP_CACHE_MINUTES', 15),
    'ppid_url' => env('GIRITONTRO_PPID_URL', 'https://kec.giritontro.wonogirikab.go.id/ppid'),
];
