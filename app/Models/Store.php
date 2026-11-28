<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Store extends Model
{
    // A stockist is either a shop you can walk into or an online one.
    public const TYPE_SHOP = 'shop';
    public const TYPE_ESHOP = 'eshop';

    public const TYPES = [
        self::TYPE_SHOP => 'Shop',
        self::TYPE_ESHOP => 'E-shop',
    ];

    protected $fillable = [
        'name', 'slug', 'type', 'city', 'postcode', 'address',
        'phone', 'email', 'opening_hours', 'map_link', 'website',
        'latitude', 'longitude', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $s) {
            if (empty($s->slug)) $s->slug = Str::slug(trim($s->name.' '.$s->city));
        });
    }

    public function isEshop(): bool { return $this->type === self::TYPE_ESHOP; }

    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeOrdered($q) { return $q->orderBy('sort_order')->orderBy('city'); }
}
