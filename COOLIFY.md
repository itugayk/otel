# Vivre Boutique Hotel — Coolify Deploy Notları

Tek container'da **PHP-FPM + Nginx + Supervisor**. MySQL Coolify üzerinde ayrı bir servis.
Migration ve demo seed entrypoint'te otomatik çalışır (seed yalnızca DB boşsa).

## 1) MySQL servisi
- Coolify → New Resource → Database → **MySQL 8**
- Veritabanı: `vivre_db` · Kullanıcı: `vivre` · Şifreyi kaydedin
- Internal hostname'i not alın (env'de `DB_HOST` olacak)

## 2) Uygulama servisi
- Coolify → New Resource → Application → **Dockerfile**
- Repo: `github.com/itugayk/otel` · Branch: `main` · Build path: `/`
- Port: `80` · Domain: `otel.demo.dijifa.com`

## 3) Environment Variables
```
APP_NAME=Vivre Boutique Hotel
APP_ENV=production
APP_KEY=                      # boş bırakılırsa ilk açılışta otomatik üretilir (kalıcılık için kendiniz üretip girin: php artisan key:generate --show)
APP_DEBUG=false
APP_URL=https://otel.demo.dijifa.com
APP_LOCALE=tr

LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=<coolify-mysql-internal-host>
DB_PORT=3306
DB_DATABASE=vivre_db
DB_USERNAME=vivre
DB_PASSWORD=<adım 1'deki şifre>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public

MAIL_MAILER=log               # gerçek e-posta için smtp + MAIL_* doldurun
MAIL_FROM_ADDRESS=rezervasyon@vivrehotel.com
MAIL_FROM_NAME="Vivre Boutique Hotel"

RUN_MIGRATIONS=true
RUN_SEED=true                 # ilk deploy'da demo veriyi yükler; doluysa atlar
```

> **APP_KEY önerisi:** Kalıcı oturumlar için kendi anahtarınızı üretip girin:
> `php artisan key:generate --show` → çıktıyı `APP_KEY` olarak yapıştırın.

## 4) Persistent Storage
- Coolify → Application → Storage → Volume mount:
  `/var/www/html/storage/app/public` (yüklenen oda/galeri görselleri kaybolmasın)

## 5) Domain & SSL
- Domain: `otel.demo.dijifa.com` (wildcard A kaydı sunucuya yönlendirilmiş)
- Coolify otomatik Let's Encrypt SSL üretir

## 6) Health Check
- Path: `/up` → 200 "ok"

## 7) İlk deploy sonrası
- Admin paneli: `https://otel.demo.dijifa.com/admin`
- Demo giriş: **admin@vivrehotel.com / password** (seed ile oluşur — production'da değiştirin!)
- Yeni admin: Terminal → `php artisan make:filament-user`
- **Site Ayarları** (admin → Ayarlar → Site Ayarları): telefon, e-posta, sosyal medya,
  giriş/çıkış saatleri, kapalı günler — buradan düzenlenir.
- **Oda Tipleri / Olanaklar / Galeri / Yorumlar** içeriği admin'den yönetilir.
- **Rezervasyonlar** ve **Takvim** ile doluluk takip edilir; **Müsaitlik Blokları** ile
  bakım/özel tarihler satışa kapatılır.

## Yerel Docker testi
```bash
cp .env.example .env
echo "DB_PASSWORD=changeme" >> .env
docker compose up --build
```
- Site:  http://localhost:8080
- Admin: http://localhost:8080/admin

## Notlar
- `intl`, `gd`, `zip`, `pdo_mysql`, `opcache(+JIT)` Dockerfile'da kurulu
- Frontend asset'leri (Vite/Tailwind) image build aşamasında derlenir (node stage)
- Migration + (boşsa) seed entrypoint'te otomatik çalışır
- Storage symlink otomatik kurulur
- Demo görselleri Unsplash'tan çekilir; admin'den kendi görsellerinizi yükleyebilirsiniz
