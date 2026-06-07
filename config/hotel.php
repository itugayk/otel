<?php

/*
|--------------------------------------------------------------------------
| Otel varsayılanları
|--------------------------------------------------------------------------
| Bu değerler "settings" tablosundaki aynı anahtarlarla override edilebilir.
| Admin panelden değiştirilen ayarlar her zaman önceliklidir.
*/

return [
    'name'        => 'Vivre Boutique Hotel',
    'short_name'  => 'Vivre',
    'tagline'     => 'Sakin lüksün adresi',
    'description' => 'Sınırlı sayıda özel oda, spa, ödüllü restoran ve kişiye özel hizmet. '
                    .'Vivre Boutique Hotel’de her detay huzur ve zarafet için tasarlandı.',

    // İletişim
    'contact_phone'      => '+90 252 555 0 100',
    'contact_phone_e164' => '+902525550100',
    'whatsapp'           => '+905555550100',
    'contact_email'      => 'rezervasyon@vivrehotel.com',
    'address'            => 'Yalıkavak Marina Mevkii No:12, Bodrum / Muğla',
    'map_embed'          => 'https://www.google.com/maps?q=Yal%C4%B1kavak%20Bodrum&output=embed',

    // Sosyal medya
    'social' => [
        'instagram' => 'https://instagram.com/vivrehotel',
        'facebook'  => 'https://facebook.com/vivrehotel',
        'youtube'   => 'https://youtube.com/@vivrehotel',
        'x'         => 'https://x.com/vivrehotel',
    ],

    // Para birimi
    'currency'        => 'TRY',
    'currency_symbol' => '₺',

    // Giriş / çıkış saatleri
    'check_in_time'  => '14:00',
    'check_out_time' => '12:00',

    // Rezervasyon kuralları
    'min_nights'           => 1,
    'max_guests'           => 6,
    'booking_horizon_days' => 365, // kaç gün ileriye rezervasyon açılır

    // Resepsiyon / genel saatler (vitrin)
    'working_hours' => [
        'Resepsiyon'  => '7/24 Açık',
        'Restoran'    => '07:00 - 23:00',
        'Spa & Havuz' => '08:00 - 21:00',
    ],

    // Otel geneli kapalı / bakım günleri (rezervasyonda bloklanır) — YYYY-MM-DD
    'holidays' => [],

    // Ana sayfa sayaçları
    'stats' => [
        ['value' => 18,  'suffix' => '',  'label' => 'Özel oda & suit'],
        ['value' => 4,   'suffix' => '★', 'label' => 'Misafir puanı (4.9)'],
        ['value' => 12,  'suffix' => '',  'label' => 'Yıllık deneyim'],
        ['value' => 100, 'suffix' => '%', 'label' => 'Kişiye özel hizmet'],
    ],
];
