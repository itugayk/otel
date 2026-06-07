<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenities = [
            [
                'name' => 'Vivre Spa & Wellness', 'category' => 'spa', 'icon' => 'spa', 'featured' => true, 'sort_order' => 1,
                'short_description' => 'Hamam, sauna ve kişiye özel masaj ritüelleriyle ruhunuzu dinlendirin.',
                'description' => '<p>Doğal taş ve ahşabın huzur veren atmosferinde; geleneksel Türk hamamı, Finlandiya saunası, buhar odası ve kişiye özel masaj ritüelleri sizi bekliyor.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Akdeniz Restoranı', 'category' => 'dining', 'icon' => 'dining', 'featured' => true, 'sort_order' => 2,
                'short_description' => 'Günlük taze, yerel ürünlerle hazırlanan ödüllü Akdeniz mutfağı.',
                'description' => '<p>Şefimizin yerel üreticilerden seçtiği günlük taze ürünlerle hazırladığı menü; deniz ürünleri, zeytinyağlılar ve mevsimsel lezzetlerle Ege’nin ruhunu masanıza taşır.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1592861956120-e524fc739696?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Sonsuzluk Havuzu', 'category' => 'wellness', 'icon' => 'pool', 'featured' => true, 'sort_order' => 3,
                'short_description' => 'Denizle bütünleşen manzarada ısıtmalı sonsuzluk havuzu.',
                'description' => '<p>Ufukta denizle birleşen sonsuzluk havuzumuzda gününüzü güneşlenerek geçirin; özel şezlonglar ve havuz başı servisiyle konfor hep yanınızda.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1572331165267-854da2b10ccc?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Gün Batımı Bar', 'category' => 'dining', 'icon' => 'wine', 'featured' => false, 'sort_order' => 4,
                'short_description' => 'İmza kokteyller ve seçkin şaraplar eşliğinde eşsiz gün batımı.',
                'description' => '<p>Teras barımızda; imza kokteyller, dünya şarapları ve hafif atıştırmalıklar eşliğinde Ege’nin büyüleyici gün batımına tanıklık edin.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Özel Plaj', 'category' => 'experience', 'icon' => 'beach', 'featured' => false, 'sort_order' => 5,
                'short_description' => 'Berrak koyda özel plaj, şezlong ve plaj servisi.',
                'description' => '<p>Otelimize ait özel koyda; berrak sular, konforlu şezlonglar ve kesintisiz plaj servisiyle denizin tadını çıkarın.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Yoga & Meditasyon', 'category' => 'experience', 'icon' => 'leaf', 'featured' => false, 'sort_order' => 6,
                'short_description' => 'Gün doğumunda eşlikli yoga ve meditasyon seansları.',
                'description' => '<p>Deniz manzaralı terasımızda, uzman eğitmenler eşliğinde gün doğumu yoga ve meditasyon seanslarıyla güne huzurla başlayın.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1545205597-3d9d02c29597?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'name' => 'Concierge & Transfer', 'category' => 'service', 'icon' => 'concierge', 'featured' => false, 'sort_order' => 7,
                'short_description' => 'Havalimanı transferi, tekne turu ve kişiye özel planlama.',
                'description' => '<p>Concierge ekibimiz; havalimanı transferinden özel tekne turlarına, restoran rezervasyonlarından günlük gezilere kadar her detayı sizin için planlar.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        foreach ($amenities as $data) {
            Amenity::updateOrCreate(['slug' => Str::slug($data['name'])], $data + ['is_active' => true]);
        }
    }
}
