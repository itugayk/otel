<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Amenity extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    protected $casts = [
        'featured'   => 'boolean',
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public const CATEGORIES = [
        'spa'        => 'Spa & Wellness',
        'dining'     => 'Restoran & Bar',
        'wellness'   => 'Havuz & Fitness',
        'experience' => 'Deneyimler',
        'service'    => 'Hizmetler',
    ];

    protected static function booted(): void
    {
        static::saving(function (Amenity $a) {
            if (blank($a->slug) && filled($a->name)) {
                $a->slug = Str::slug($a->name);
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('featured', true);
    }

    public function imageUrl(): string
    {
        return $this->getFirstMediaUrl('image') ?: ($this->image_url ?: '');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }
}
