<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class RoomType extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    protected $casts = [
        'amenities'         => 'array',
        'base_price'        => 'decimal:2',
        'capacity_adults'   => 'integer',
        'capacity_children' => 'integer',
        'size_m2'           => 'integer',
        'quantity'          => 'integer',
        'featured'          => 'boolean',
        'is_active'         => 'boolean',
        'sort_order'        => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (RoomType $rt) {
            if (blank($rt->slug) && filled($rt->name)) {
                $rt->slug = Str::slug($rt->name);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function availabilityBlocks(): HasMany
    {
        return $this->hasMany(AvailabilityBlock::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('featured', true);
    }

    /* ---------------------------------------------------------- Görseller */

    public function coverImage(): string
    {
        return $this->getFirstMediaUrl('cover')
            ?: $this->getFirstMediaUrl('gallery')
            ?: ($this->hero_image_url ?: '');
    }

    /** @return array<int, string> */
    public function galleryImages(): array
    {
        $urls = $this->getMedia('gallery')->map(fn (Media $m) => $m->getUrl())->all();

        if (empty($urls) && $this->hero_image_url) {
            $urls = [$this->hero_image_url];
        }

        return $urls;
    }

    public function capacityLabel(): string
    {
        $parts = [trim($this->capacity_adults.' yetişkin')];
        if ($this->capacity_children > 0) {
            $parts[] = $this->capacity_children.' çocuk';
        }

        return implode(' · ', $parts);
    }

    /** Aktif (envanteri meşgul eden) rezervasyon sorgusu. */
    public function occupyingReservations(): HasMany
    {
        return $this->reservations()->whereIn('status', ReservationStatus::occupying());
    }
}
