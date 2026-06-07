<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            ['Süit yatak odası', 'rooms', 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1000&q=80'],
            ['Deniz manzaralı teras', 'rooms', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1000&q=80'],
            ['Spa & hamam', 'spa', 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1000&q=80'],
            ['Masaj odası', 'spa', 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1000&q=80'],
            ['Akdeniz restoranı', 'dining', 'https://images.unsplash.com/photo-1592861956120-e524fc739696?auto=format&fit=crop&w=1000&q=80'],
            ['Şarap & kokteyl', 'dining', 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1000&q=80'],
            ['Sonsuzluk havuzu', 'common', 'https://images.unsplash.com/photo-1572331165267-854da2b10ccc?auto=format&fit=crop&w=1000&q=80'],
            ['Otel dış cephe', 'exterior', 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1000&q=80'],
            ['Bahçe & zeytinlik', 'exterior', 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1000&q=80'],
            ['Lobi & resepsiyon', 'common', 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=1000&q=80'],
            ['Özel plaj', 'exterior', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=80'],
            ['Suit oturma alanı', 'rooms', 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=1000&q=80'],
        ];

        foreach ($images as $i => [$title, $category, $url]) {
            GalleryImage::updateOrCreate(
                ['image_url' => $url],
                ['title' => $title, 'category' => $category, 'sort_order' => $i + 1, 'is_published' => true],
            );
        }
    }
}
