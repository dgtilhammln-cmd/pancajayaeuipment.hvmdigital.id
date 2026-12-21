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
        'search_aliases', 'business_scenarios',
    ];

    protected $casts = [
        'is_active'          => 'boolean',
        'show_in_catalog'    => 'boolean',
        'order'              => 'integer',
        'price'              => 'float',
        'rating'             => 'float',
        'gallery'            => 'array',
        'specifications'     => 'array',
        'faqs'               => 'array',
        'business_scenarios' => 'array',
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
     * Resolve custom generated HD transparent studio PNG 1-to-1 by exact matching product slug only.
     * Other products use their own unique product image from storage.
     */
    public function getHdStudioPngPath(): ?string
    {
        $autoHdPath = "images/catalog-hd/{$this->slug}.png";
        if (file_exists(public_path($autoHdPath))) {
            return $autoHdPath;
        }

        $exactMap = [
            'two-post-lift-clear-base-frame-heshbon-hl26k-lift-perbaikan-mobil-1351456' => 'images/cat-two-post-lift.png',
            'four-post-lift-heshbon-hl46h-lift-perbaikan-mobil-6227922'                => 'images/cat-four-post-lift.png',
            'scissors-liftmirage-lift-ms35-lift-perbaikanspooring-mobil-6231668'        => 'images/pje-about-lift.png',
            'spooring-wheel-alignment-8-sensor-wire-heshbon-ha700-6227836'              => 'images/prod-spooring.png',
            'heshbon-wheel-balancer-hw130b-7409636'                                     => 'images/prod-wheel-balancer.png',
            'tire-changer-2-assistant-heshbon-ht230-alat-ganti-ban-mobil-6227736'       => 'images/prod-tyre-changer.png',
            'nitrogen-generator-fs6000-pompa-nitrogen-3618761'                          => 'images/prod-nitrogen.png',
            'air-compressor-super-power-3629263'                                        => 'images/prod-compressor.png',
            'refrigerant-recycler-heshbon-hr375-recycle-ac-tools-set-7411618'           => 'images/prod-ac-recycler.png',
            'chassis-road-simulator-lift-kit-kaki-kaki-mobil-7608640'                   => 'images/cat-peralatan-bengkel.png',
            'spot-welding-auto-repair-machine-kernel-kl155016a-3618337'                 => 'images/cat-body-repair.png',
            'lift-cuci-mobil-single-post-lift-jack-rotary-model-hbeam-3629266'          => 'images/cat-car-wash.png',
            'hidrolis-press-kernel-6230168'                                             => 'images/cat-hidrolik.png',
            '-atf-exchanger-dt800xa-alat-kuras-oli-7411953'                             => 'images/cat-oil-grease.png',
            'tire-bead-seater-tire-bazoka-kernel-6230202'                               => 'images/cat-perbaikan-ban.png',
            'uji-emisi-gas-buang-kendaraan-bermotor-4-gas-analyzer-heshbon-hg520-1353440' => 'images/cat-tune-up.png',
        ];

        return $exactMap[$this->slug] ?? null;
    }

    public function getImageUrlAttribute(): string
    {
        $pngPath = $this->getHdStudioPngPath();
        if ($pngPath) {
            $fullPath = public_path($pngPath);
            if (file_exists($fullPath)) {
                return asset($pngPath) . '?v=' . filemtime($fullPath);
            }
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
