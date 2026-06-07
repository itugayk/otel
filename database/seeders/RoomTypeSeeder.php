<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Bahçe Manzaralı Oda',
                'short_description' => 'Akdeniz bahçesine açılan, doğal dokularla bezeli sakin bir başlangıç.',
                'description' => '<p>Zeytin ağaçlarının gölgesindeki bahçeye bakan bu zarif oda; sade lüks anlayışını, doğal keten tekstiller ve yumuşak ışıkla buluşturur. Sabah kahvenizi özel balkonunuzda yudumlayın.</p>',
                'capacity_adults' => 2, 'capacity_children' => 0, 'size_m2' => 28, 'bed_type' => 'King Size',
                'view' => 'Bahçe', 'base_price' => 6500, 'quantity' => 6, 'featured' => false, 'sort_order' => 1,
                'amenities' => ['Özel balkon', 'King size yatak', 'Mini bar', 'Espresso makinesi', 'Ücretsiz Wi-Fi', 'Yağmur duşu'],
                'hero_image_url' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1400&q=80',
            ],
            [
                'name' => 'Deniz Manzaralı Deluxe Oda',
                'short_description' => 'Ferah, ışık dolu ve Ege’nin masmavisine açılan bir kaçış.',
                'description' => '<p>Geniş pencerelerinden Ege Denizi’nin panoramik manzarasını sunan Deluxe odamız; konforlu oturma köşesi ve özel terasıyla huzurlu anlar vaat eder.</p>',
                'capacity_adults' => 2, 'capacity_children' => 1, 'size_m2' => 34, 'bed_type' => 'King Size',
                'view' => 'Deniz', 'base_price' => 9500, 'quantity' => 5, 'featured' => true, 'sort_order' => 2,
                'amenities' => ['Deniz manzaralı teras', 'King size yatak', 'Oturma köşesi', 'Mini bar', 'Nespresso', 'Bornoz & terlik', 'Ücretsiz Wi-Fi'],
                'hero_image_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1400&q=80',
            ],
            [
                'name' => 'Junior Suit',
                'short_description' => 'Ayrı oturma alanı ve geniş terasıyla zarif bir suit deneyimi.',
                'description' => '<p>Ayrı oturma alanı, geniş özel teras ve özenle seçilmiş mobilyalarıyla Junior Suit; uzun konaklamalar ve özel anlar için tasarlandı.</p>',
                'capacity_adults' => 2, 'capacity_children' => 1, 'size_m2' => 45, 'bed_type' => 'King Size + Açılır Kanepe',
                'view' => 'Deniz', 'base_price' => 13500, 'quantity' => 3, 'featured' => true, 'sort_order' => 3,
                'amenities' => ['Geniş teras', 'Ayrı oturma alanı', 'King size yatak', 'Mini bar', 'Nespresso', 'Akıllı TV', 'Bornoz & terlik', 'Yağmur duşu'],
                'hero_image_url' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=1400&q=80',
            ],
            [
                'name' => 'Vivre Suit — Teras & Jakuzi',
                'short_description' => 'Özel jakuzili terası ve eşsiz gün batımı manzarasıyla imza suitimiz.',
                'description' => '<p>Otelimizin en gözde suiti; özel jakuzili terası, kral dairesi konforu ve Ege’nin en güzel gün batımı manzarasıyla unutulmaz bir deneyim sunar.</p>',
                'capacity_adults' => 2, 'capacity_children' => 0, 'size_m2' => 60, 'bed_type' => 'King Size',
                'view' => 'Panoramik Deniz', 'base_price' => 19500, 'quantity' => 2, 'featured' => true, 'sort_order' => 4,
                'amenities' => ['Özel jakuzili teras', 'Panoramik manzara', 'King size yatak', 'Karşılama şampanyası', 'Premium mini bar', 'Nespresso', 'Akıllı ev sistemi', 'Bornoz & terlik'],
                'hero_image_url' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1400&q=80',
            ],
            [
                'name' => 'Aile Suiti',
                'short_description' => 'İki yatak odası, geniş yaşam alanı; aileler için konforlu bir yuva.',
                'description' => '<p>İki ayrı yatak odası ve ferah yaşam alanıyla aileler için tasarlanan suitimiz; mahremiyet ve konforu bir arada sunar.</p>',
                'capacity_adults' => 4, 'capacity_children' => 2, 'size_m2' => 70, 'bed_type' => '2 Yatak Odası (King + 2 Tek)',
                'view' => 'Bahçe & Deniz', 'base_price' => 22000, 'quantity' => 2, 'featured' => false, 'sort_order' => 5,
                'amenities' => ['İki yatak odası', 'Geniş oturma alanı', 'Özel teras', 'Mini mutfak', 'Mini bar', 'Akıllı TV', 'Çocuk olanakları', 'Ücretsiz Wi-Fi'],
                'hero_image_url' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1400&q=80',
            ],
        ];

        foreach ($rooms as $data) {
            RoomType::updateOrCreate(['slug' => \Illuminate\Support\Str::slug($data['name'])], $data + ['is_active' => true]);
        }
    }
}
