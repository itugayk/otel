# Vivre Boutique Hotel 🛎️

Lüks bir **butik otel** vitrin sitesi + **oda müsaitlik / online rezervasyon** sistemi +
**Filament yönetim paneli**. Laravel 12, Filament 3, Livewire 3, Tailwind CSS v4 ve Alpine.js ile geliştirildi.

> Premium portfolyo demosu — **Bodrum / Yalıkavak** temalı kurgusal "Vivre Boutique Hotel" markası.

## ✨ Özellikler

### Vitrin (public)
- Sinematik **ana sayfa** + hero'da müsaitlik arama widget'ı (giriş/çıkış + misafir)
- **Odalar & Suitler** — liste + detay (galeri, olanaklar, fiyat, rezervasyon kutusu)
- **Olanaklar** — spa, restoran, havuz, deneyimler (zigzag tanıtım düzeni)
- **Galeri** — kategori filtreli ızgara
- **Konum & Çevre** — harita + ulaşım bilgileri
- **İletişim** — form + iletişim bilgileri
- Koyu orman yeşili + altın + krem palet; Cormorant (serif) + Jost tipografi
- SEO: `Hotel` + `HotelRoom` JSON-LD, Open Graph, canonical

### Online Rezervasyon (Livewire)
- 4 adımlı sihirbaz: **tarih & misafir → müsait odalar → bilgiler → onay**
- Gerçek **müsaitlik motoru**: tarih çakışması + oda adedi (envanter) + bloklu/kapalı günler
- Gece × fiyat üzerinden anlık fiyat hesabı; yarış koşulu koruması
- Otomatik rezervasyon numarası (`VB-XXXXXX`) + bilgilendirme e-postası

### Yönetim Paneli (`/admin`)
- **Oda Tipleri** CRUD (kapasite, fiyat, adet, olanaklar, kapak + galeri — Spatie Media)
- **Rezervasyonlar** — durum yönetimi (onayla/iptal), filtreler, doluluk kontrollü kayıt
- **Takvim** — aylık doluluk görünümü
- **Müsaitlik Blokları** — oda/otel bazında tarih kapatma
- **Olanaklar · Galeri · Misafir Yorumları** içerik yönetimi
- **Site Ayarları** — iletişim, sosyal, saatler, rezervasyon kuralları
- Dashboard widget'ları: onay bekleyen, bugün giriş, aylık gelir, yaklaşan girişler

## 🚀 Yerel kurulum
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run build         # veya: npm run dev
php artisan serve
```
- Site: http://localhost:8000
- Admin: http://localhost:8000/admin → **admin@vivrehotel.com / password**

## 🐳 Docker / Deploy
Tek container (PHP-FPM + Nginx + Supervisor). Ayrıntılar için **[COOLIFY.md](COOLIFY.md)**.
```bash
docker compose up --build   # http://localhost:8080
```

## 🧱 Teknoloji
Laravel 12 · Filament 3.2 · Livewire 3 · Tailwind CSS v4 · Alpine.js · Spatie Media Library · MySQL/SQLite

---
Demo: **otel.demo.dijifa.com**
