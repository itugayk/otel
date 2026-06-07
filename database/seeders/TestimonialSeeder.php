<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'guest_name' => 'Elif & Mert Yıldız', 'location' => 'İstanbul', 'stay_type' => 'Vivre Suit',
                'rating' => 5, 'sort_order' => 1,
                'comment' => 'Hayatımızdaki en huzurlu tatildi. Jakuzili terastan izlediğimiz gün batımı ve ekibin ilgisi kusursuzdu.',
                'avatar_url' => 'https://i.pravatar.cc/120?img=32',
            ],
            [
                'guest_name' => 'Caroline Dupont', 'location' => 'Paris', 'stay_type' => 'Deniz Manzaralı Deluxe Oda',
                'rating' => 5, 'sort_order' => 2,
                'comment' => 'Küçük ama mükemmel bir otel. Restoran olağanüstü, spa ise tam bir kaçış noktası. Kesinlikle döneceğiz.',
                'avatar_url' => 'https://i.pravatar.cc/120?img=45',
            ],
            [
                'guest_name' => 'Ahmet Korkmaz', 'location' => 'Ankara', 'stay_type' => 'Junior Suit',
                'rating' => 5, 'sort_order' => 3,
                'comment' => 'Detaylara gösterilen özen inanılmaz. Sessizlik, zarafet ve samimiyet bir arada. Teşekkürler Vivre.',
                'avatar_url' => 'https://i.pravatar.cc/120?img=12',
            ],
            [
                'guest_name' => 'Sofia Rossi', 'location' => 'Milano', 'stay_type' => 'Aile Suiti',
                'rating' => 4, 'sort_order' => 4,
                'comment' => 'Çocuklarımızla harika vakit geçirdik. Özel plaj ve havuz mükemmeldi, personel çok ilgiliydi.',
                'avatar_url' => 'https://i.pravatar.cc/120?img=20',
            ],
        ];

        foreach ($items as $data) {
            Testimonial::updateOrCreate(
                ['guest_name' => $data['guest_name'], 'comment' => $data['comment']],
                $data + ['is_published' => true],
            );
        }
    }
}
