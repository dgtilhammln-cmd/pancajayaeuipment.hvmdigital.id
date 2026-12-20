<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Setting;

class ArticleController extends Controller
{
    public function index()
    {
        $activeCategory = request('category');

        $featured = Article::published()
            ->byCategory($activeCategory)
            ->latest('published_at')
            ->latest('id')
            ->first();

        $latestPosts = Article::published()
            ->when($featured, fn($q) => $q->where('id', '!=', $featured->id))
            ->latest('published_at')
            ->latest('id')
            ->limit(4)
            ->get();

        // Pastikan Artikel Terbaru selalu tampil 4 item jika total artikel >= 4
        if ($latestPosts->count() < 4) {
            $latestPosts = Article::published()
                ->latest('published_at')
                ->latest('id')
                ->limit(4)
                ->get();
        }

        $articles = Article::published()
            ->byCategory($activeCategory)
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Article::published()
            ->select('category')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        $popular    = Article::published()->orderByDesc('views')->limit(5)->get();
        $settings   = Setting::getAllAsArray();
        $appUrl     = rtrim(config('app.url'), '/');

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');

        $seo = [
            'title'       => $settings['meta_title_articles'] ?? ('Artikel & Informasi | Blog ' . $comp),
            'description' => $settings['meta_desc_articles'] ?? ($tagline ?: ('Kumpulan artikel dan informasi dari ' . $comp)),
            'og_image'    => !empty($settings['og_image_default']) ? $appUrl.'/storage/'.$settings['og_image_default'] : (!empty($settings['logo']) ? $appUrl.'/storage/'.$settings['logo'] : $appUrl.'/images/og-default.jpg'),
            'canonical'   => route('articles'),
            'keywords'    => $settings['meta_keywords_articles'] ?? '',
        ];

        // Lindungi GSC agar URL berparameter (?category=..., ?page=..., dll.) tidak terindex
        if (!empty(request()->query())) {
            $seo['robots'] = 'noindex, follow';
        }

        $breadcrumbs = [
            ['name' => 'Home',    'url' => route('home')],
            ['name' => 'Artikel', 'url' => route('articles')],
        ];

        return view('articles.index', compact(
            'articles',
            'featured',
            'latestPosts',
            'categories',
            'activeCategory',
            'popular',
            'settings',
            'seo',
            'breadcrumbs'
        ));
    }

    public function show(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();
        $article->incrementViews();

        $related = Article::published()->where('id','!=',$article->id)
            ->where('category', $article->category)->latest()->limit(3)->get();
        if ($related->count() < 3) {
            $related = Article::published()->where('id','!=',$article->id)->latest()->limit(3)->get();
        }

        $settings = Setting::getAllAsArray();
        $appUrl   = rtrim(config('app.url'), '/');

        // OG image — absolute URL using app.url
        $ogImg = $article->og_image
            ? $appUrl.'/storage/'.$article->og_image
            : ($article->image ? $appUrl.'/storage/'.$article->image : (!empty($settings['og_image_default']) ? $appUrl.'/storage/'.$settings['og_image_default'] : $appUrl.'/images/og-default.jpg'));

        // Fix reading time from actual word count
        $wordCount  = str_word_count(strip_tags($article->content ?? ''));
        $readTime   = max(1, (int) ceil($wordCount / 200));

        $seo = [
            'title'        => $article->meta_title,
            'description'  => $article->meta_desc,
            'keywords'     => $article->meta_keywords,
            'og_image'     => $ogImg,
            'canonical'    => route('articles.show', $slug),
            'og_type'      => 'article',
            // Article-specific OG
            'article_published' => $article->published_at?->toIso8601String(),
            'article_modified'  => $article->updated_at->toIso8601String(),
            'article_author'    => $article->author ?? ('Tim ' . Setting::get('company_name', config('app.name'))),
            'article_section'   => $article->category ?? 'Artikel',
        ];

        $breadcrumbs = [
            ['name' => 'Home',    'url' => route('home')],
            ['name' => 'Artikel', 'url' => route('articles')],
            ['name' => $article->title, 'url' => route('articles.show', $slug)],
        ];

        // Related Services for Hub-and-Spoke internal linking
        $relatedServices = \App\Models\Service::active()->ordered()->limit(4)->get();

        // Schema is handled uniformly by components/seo.blade.php linked @graph
        $schema = null;

        return view('articles.show', compact('article','related','relatedServices','settings','seo','schema','breadcrumbs','readTime','wordCount'));
    }
}
