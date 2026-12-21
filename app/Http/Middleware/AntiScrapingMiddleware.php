<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class AntiScrapingMiddleware
{
    /**
     * Legitimate search, AI search, and social preview bots allowed through.
     */
    private const ALLOWED_BOTS = [
        'googlebot',
        'google-inspectiontool',
        'adsbot-google',
        'bingbot',
        'slurp',
        'duckduckbot',
        'baiduspider',
        'yandexbot',
        'applebot',
        'facebookexternalhit',
        'whatsapp',
        'telegrambot',
        'twitterbot',
        'linkedinbot',
        'oai-searchbot',
        'chatgpt-user',
        'gptbot',
        'claudebot',
        'perplexitybot',
        'anthropic-ai',
    ];

    /**
     * Known scraping libraries, CLI tools, and headless automation signatures.
     */
    private const BLOCKED_SCRAPERS = [
        'python-requests',
        'python-urllib',
        'python/',
        'aiohttp',
        'httpx',
        'scrapy',
        'beautifulsoup',
        'mechanize',
        'curl/',
        'wget/',
        'go-http-client',
        'apache-httpclient',
        'okhttp',
        'java/',
        'node-fetch',
        'axios/',
        'undici',
        'libwww-perl',
        'guzzlehttp',
        'postmanruntime',
        'insomnia',
        'headlesschrome',
        'phantomjs',
        'playwright',
        'puppeteer',
        'selenium',
        'httrack',
        'webcopier',
        'offline explorer',
        'harvest',
        'emailcollector',
        'webstripper',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Zero-DB early drop for common vulnerability / exploit scanners
        $path = strtolower(ltrim($request->path(), '/'));
        if (preg_match('/^(wp-login\.php|wp-admin|wp-content|wp-includes|xmlrpc\.php|\.env|\.git|phpmyadmin|pma|adminer|vendor\/phpunit)|(\.(?:sql|bak|old|orig|swp))$/i', $path)) {
            return response('Forbidden.', 403);
        }

        if (
            $request->is('admin*') ||
            $request->is('mcp*') ||
            $request->is('oauth*') ||
            $request->is('.well-known/*') ||
            $request->is('up') ||
            $request->is('sitemap.xml') ||
            $request->is('robots.txt') ||
            $request->is('llms.txt')
        ) {
            return $next($request);
        }

        $ua = strtolower(trim((string) $request->userAgent()));

        // Allow legitimate search & social preview crawlers
        foreach (self::ALLOWED_BOTS as $bot) {
            if ($ua !== '' && str_contains($ua, $bot)) {
                return $next($request);
            }
        }

        // Block empty User-Agent or known scraper / automation signatures
        if ($ua === '') {
            return response('Access denied.', 403);
        }

        foreach (self::BLOCKED_SCRAPERS as $sig) {
            if (str_contains($ua, $sig)) {
                return response('Automated scraping is not permitted.', 403);
            }
        }

        // Rate-limit burst crawling per IP on public pages
        $key = 'anti-scrape:' . ($request->ip() ?? 'unknown');
        if (RateLimiter::tooManyAttempts($key, 90)) {
            $retryAfter = RateLimiter::availableIn($key);
            return response('Too many requests. Please slow down.', 429)
                ->header('Retry-After', (string) $retryAfter);
        }
        RateLimiter::hit($key, 60);

        return $next($request);
    }
}
