<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class Article extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'excerpt', 'key_summary', 'image', 'alt_text',
        'category', 'tags', 'is_published', 'published_at', 'views',
        'meta_title', 'meta_desc', 'meta_keywords', 'og_image', 'author',
        'faqs', 'cta_button', 'show_toc',
    ];

    protected $casts = [
        'tags'         => 'array',
        'faqs'         => 'array',
        'cta_button'   => 'array',
        'is_published' => 'boolean',
        'show_toc'     => 'boolean',
        'published_at' => 'datetime',
        'views'        => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
            if (empty($model->excerpt) && $model->content) {
                $model->excerpt = Str::limit(strip_tags($model->content), 160);
            }
        });
        static::updating(function ($model) {
            // Ensure slug uniqueness on update if explicitly changed
            if ($model->isDirty('slug') && !empty($model->slug)) {
                $base = Str::slug($model->slug);
                $slug = $base;
                $i    = 1;
                while (static::where('slug', $slug)->where('id', '!=', $model->id)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $model->slug = $slug;
            }
        });
        static::saved(function () {
            Cache::forget('sitemap_xml_content');
        });
        static::deleted(function () {
            Cache::forget('sitemap_xml_content');
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeByCategory(Builder $query, ?string $cat): Builder
    {
        return $cat ? $query->where('category', $cat) : $query;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/article-default.jpg');
    }

    public function getAltTextAttribute($v): string
    {
        $comp = \App\Models\Setting::get('company_name', config('app.name'));
        return $v ?: $this->title . ' - ' . $comp;
    }

    public function getOgImageUrlAttribute(): string
    {
        return $this->og_image
            ? asset('storage/' . $this->og_image)
            : $this->image_url;
    }

    public function getMetaTitleAttribute($value): string
    {
        return $value ?: Str::limit($this->title, 55) . ' | ' . \App\Models\Setting::get('company_name', config('app.name'));
    }

    public function getMetaDescAttribute($value): string
    {
        return $value ?: Str::limit(strip_tags($this->excerpt ?? $this->content), 155);
    }

    public function getUrlAttribute(): string
    {
        return route('articles.show', $this->slug);
    }

    public function incrementViews(): void
    {
        \Illuminate\Support\Facades\DB::table('articles')
            ->where('id', $this->id)
            ->increment('views');
    }

    public function getReadTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->content)) / 200));
    }

    public function getFormattedDateAttribute(): string
    {
        $date   = $this->published_at ?? $this->created_at;
        $months = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                   7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        return $date->day . ' ' . $months[$date->month] . ' ' . $date->year;
    }

    /**
     * Extract headings from content for Table of Contents
     */
    public function getTocAttribute(): array
    {
        if (!$this->show_toc || !$this->content) return [];
        $contentWithIds = $this->content_with_toc_ids;
        preg_match_all('/<h([23])[^>]*id=["\']?([^"\'>\s]+)["\']?[^>]*>(.*?)<\/h[23]>/i', $contentWithIds, $matches, PREG_SET_ORDER);
        $toc = [];
        foreach ($matches as $m) {
            $toc[] = [
                'level' => (int)$m[1],
                'id'    => $m[2],
                'text'  => strip_tags($m[3]),
            ];
        }
        return $toc;
    }

    /**
     * Auto-inject IDs into headings for TOC anchors and parse markdown emphasis/tables
     */
    public function getContentWithTocIdsAttribute(): string
    {
        $content = $this->content ?? '';

        // 0. Defensively convert invisible white-on-white heading spans and remove white inline text colors
        $content = preg_replace_callback(
            '/<span\b[^>]*style=["\'][^"\']*color\s*:\s*(?:rgb\(\s*255\s*,\s*255\s*,\s*255\s*\)|#fff(?:fff)?\b|white)[^"\']*["\'][^>]*>(.*?)<\/span>/is',
            function ($m) {
                $innerText = trim(strip_tags($m[1]));
                if ($innerText !== '' && mb_strlen($innerText) <= 120) {
                    return '<h2>' . $innerText . '</h2>';
                }
                return $m[1];
            },
            $content
        );
        // Clean broken nesting if <h2> ended up inside <p> right after an <img> or text
        $content = preg_replace('/<p\b([^>]*)>(.*?)(<h[23][^>]*>.*?<\/h[23]>)\s*<\/p>/is', '<p$1>$2</p>$3', $content);
        $content = preg_replace('/style=(["\'])(.*?)\bcolor\s*:\s*(?:rgb\(\s*255\s*,\s*255\s*,\s*255\s*\)|#fff(?:fff)?\b|white)\s*;?(.*?)\1/is', 'style=$1$2$3$1', $content);

        // 1. Parse bold Markdown: **bold** or __bold__
        $content = preg_replace('/(\*\*|__)(.+?)\1/s', '<strong>$2</strong>', $content);

        // 2. Parse italic Markdown: *italic* (ensure not inside HTML attributes or multiple asterisks)
        $content = preg_replace('/(?<![\w*])\*([^*\n\r]+?)\*(?![\w*])/s', '<em>$1</em>', $content);

        // 3. Wrap tables in responsive container to prevent mobile horizontal blowout
        if (str_contains($content, '<table') && !str_contains($content, 'ar-table-responsive')) {
            $content = preg_replace_callback('/<table\b[^>]*>.*?<\/table>/is', function($m) {
                return '<div class="ar-table-responsive">' . $m[0] . '</div>';
            }, $content);
        }

        // 4. Inject TOC IDs into H2 and H3
        return preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h[23]>/i', function($m) {
            $text = strip_tags($m[3]);
            $id   = \Illuminate\Support\Str::slug($text);
            // Don't duplicate id if already present
            if (str_contains($m[2], 'id=')) return $m[0];
            return "<h{$m[1]} id=\"{$id}\"{$m[2]}>{$m[3]}</h{$m[1]}>";
        }, $content);
    }
}
