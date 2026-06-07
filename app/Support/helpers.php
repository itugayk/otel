<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Ayar değeri oku. Tablo henüz yoksa (örn. migrate öncesi) default döner.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default);
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

if (! function_exists('site')) {
    /**
     * Otel bilgisi: önce settings tablosu, yoksa config/hotel.php varsayılanı.
     */
    function site(string $key, mixed $default = null): mixed
    {
        $configDefault = config("hotel.$key", $default);
        $value = setting($key, $configDefault);

        return $value === null ? $configDefault : $value;
    }
}

if (! function_exists('money')) {
    /**
     * Tutarı otelin para birimiyle biçimlendir (₺8.500).
     */
    function money(int|float|string|null $amount): string
    {
        $symbol = site('currency_symbol', '₺');

        return $symbol.number_format((float) $amount, 0, ',', '.');
    }
}
