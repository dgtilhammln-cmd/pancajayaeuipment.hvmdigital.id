<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class Service extends Model
{
    protected $fillable = [
        'service_category_id', 'name', 'slug', 'short_desc', 'description', 'image', 'brochure', 'og_image', 'gallery',
        'specifications', 'faqs',
        'price', 'rating', 'sold_count', 'shopee_link', 'tokopedia_link', 'tiktok_link',
        'icon', 'order', 'is_active', 'show_in_catalog',
        'meta_title', 'meta_desc', 'meta_keywords',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'show_in_catalog' => 'boolean',
        'order'          => 'integer',
        'price'          => 'float',
        'rating'         => 'float',
        'gallery'        => 'array',
        'specifications' => 'array',
        'faqs'           => 'array',
    ];

    public function getFormattedPriceAttribute(): ?string
    {
        return $this->price !== null && $this->price > 0 
            ? 'Rp ' . number_format($this->price, 0, ',', '.') 
            : null;
    }

    public function getFormattedRatingAttribute(): ?string
    {
        return $this->rating !== null && $this->rating > 0 
            ? number_format($this->rating, 1) 
            : null;
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
        static::saved(function () {
            Cache::forget('sitemap_xml_content');
        });
        static::deleted(function () {
            Cache::forget('sitemap_xml_content');
        });
    }

    public function scopeActive(Builder $query): Builder { return $query->where('is_active', true); }
    public function scopeCatalog(Builder $query): Builder { return $query->where('show_in_catalog', true); }
    public function scopeOrdered(Builder $query): Builder { return $query->orderBy('order')->orderBy('id'); }

    /**
     * Resolve clean generated HD transparent studio PNG path by product category/name.
     */
    public function getHdStudioPngPath(): string
    {
        $catMap = [
            'air-compressor-135739'                  => 'images/prod-compressor.png',
            'air-conditioning-system-135899'         => 'images/prod-ac-recycler.png',
            'peralatan-bengkel-553749'               => 'images/cat-peralatan-bengkel.png',
            'peralatan-body-repair-135865'           => 'images/cat-body-repair.png',
            'peralatan-cuci-mobil-motor-135757'      => 'images/cat-car-wash.png',
            'peralatan-hidrolik-556607'              => 'images/cat-hidrolik.png',
            'peralatan-oil-grease-pumps-556618'      => 'images/cat-oil-grease.png',
            'peralatan-perbaikan-ban-556628'         => 'images/cat-perbaikan-ban.png',
            'peralatan-tune-up-556637'               => 'images/cat-tune-up.png',
            'two-post-lift-556588'                   => 'images/cat-two-post-lift.png',
            'four-post-lift-556594'                  => 'images/cat-four-post-lift.png',
            'scissor-lift-556598'                    => 'images/pje-about-lift.png',
            'mesin-balancing-wheel-balancer-556657'  => 'images/prod-wheel-balancer.png',
            'mesin-pembuka-ban-tyre-changer-556669'  => 'images/prod-tyre-changer.png',
            'mesin-spooring-wheel-alignment-556680'  => 'images/prod-spooring.png',
            'pompa-nitrogen-nitrogen-generator-556693' => 'images/prod-nitrogen.png',
        ];
        $catSlug = $this->category?->slug ?? '';
        if ($catSlug && isset($catMap[$catSlug]) && file_exists(public_path($catMap[$catSlug]))) {
            return $catMap[$catSlug];
        }

        $haystack = strtolower(($this->category?->name ?? '') . ' ' . ($this->name ?? ''));
        if (str_contains($haystack, 'spooring') || str_contains($haystack, 'alignment')) {
            return 'images/prod-spooring.png';
        }
        if (str_contains($haystack, 'balanc')) {
            return 'images/prod-wheel-balancer.png';
        }
        if (str_contains($haystack, 'pembuka ban') || str_contains($haystack, 'tyre') || str_contains($haystack, 'tire')) {
            return 'images/prod-tyre-changer.png';
        }
        if (str_contains($haystack, 'nitrogen')) {
            return 'images/prod-nitrogen.png';
        }
        if (str_contains($haystack, 'compressor') || str_contains($haystack, 'kompresor')) {
            return 'images/prod-compressor.png';
        }
        if (str_contains($haystack, 'air conditioning') || str_contains($haystack, 'refrigerant') || str_contains($haystack, 'freon')) {
            return 'images/prod-ac-recycler.png';
        }
        if (str_contains($haystack, 'two post')) {
            return 'images/cat-two-post-lift.png';
        }
        if (str_contains($haystack, 'four post')) {
            return 'images/cat-four-post-lift.png';
        }
        if (str_contains($haystack, 'hidrolik') || str_contains($haystack, 'press') || str_contains($haystack, 'crane') || str_contains($haystack, 'jack')) {
            return 'images/cat-hidrolik.png';
        }
        return 'images/pje-about-lift.png';
    }

    public function getImageUrlAttribute(): string
    {
        $pngPath = $this->getHdStudioPngPath();
        $fullPath = public_path($pngPath);
        if (file_exists($fullPath)) {
            return asset($pngPath) . '?v=' . filemtime($fullPath);
        }
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/brand-default.svg');
    }
    public function getAltTextAttribute($v): string
    {
        $comp = \App\Models\Setting::get('company_name', config('app.name'));
        return $v ?: $this->name . ' - ' . $comp;
    }
    public function getOgImageUrlAttribute(): string
    {
        if ($this->og_image) {
            return asset('storage/' . $this->og_image);
        }
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return $this->image_url;
    }
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];
        if ($this->image) {
            $urls[] = asset('storage/' . $this->image);
        }
        if (is_array($this->gallery)) {
            foreach ($this->gallery as $img) {
                $url = asset('storage/' . $img);
                if (!in_array($url, $urls, true)) {
                    $urls[] = $url;
                }
            }
        }
        return $urls;
    }
    public function getSecondaryImageUrlAttribute(): ?string
    {
        return null;
    }
    public function getMetaTitleAttribute($v): string
    {
        return $v ?: $this->name . ' | ' . \App\Models\Setting::get('company_name', config('app.name'));
    }
    public function getMetaDescAttribute($v): string
    {
        return $v ?: Str::limit(strip_tags($this->short_desc ?? $this->description ?? ''), 155);
    }
    public function getUrlAttribute(): string
    {
        return route('products.show', $this->slug);
    }
}
