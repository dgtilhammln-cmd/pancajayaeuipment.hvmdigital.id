<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;

class OptimizeResponseMiddleware
{
    /**
     * Handle an incoming request.
     * Optimize HTML response: inject lazy loading, rewrite webp images, add caching headers, minify output.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $contentType = $response->headers->get('Content-Type', '');
        
        // Add performance headers for text/html responses
        if (str_contains($contentType, 'text/html') && $response->getStatusCode() === 200) {
            $content = $response->getContent();

            if ($content) {
                // 1. Auto-inject loading="lazy" decoding="async" for <img> elements missing loading attribute
                $content = $this->injectLazyLoading($content);

                // 2. Auto-rewrite /storage/*.jpg|png to .webp if .webp file exists on disk
                $content = $this->rewriteWebpImages($content);

                // 3. Protect public contact info (email, phone, wa.me) from HTML scrapers via XOR+Base64 JS hydration
                if (!$request->is('admin*') && !$request->is('mcp*')) {
                    $content = $this->protectContacts($content);
                }

                // 4. Minify HTML
                $content = $this->minifyHtml($content);

                $response->setContent($content);
            }

            // HTTP Caching & Speed Headers (Vary only Accept-Encoding so proxy/LiteSpeed cache is shared, not fragmented by User-Agent)
            if (!$request->is('admin*') && !$request->is('oauth*') && $request->isMethod('GET')) {
                $response->headers->set('Cache-Control', 'public, max-age=1800, s-maxage=3600, must-revalidate');
                $response->headers->set('Vary', 'Accept-Encoding');
                $etag = '"' . md5((string) $response->getContent()) . '"';
                $response->headers->set('ETag', $etag);

                if (trim((string) $request->header('If-None-Match', '')) === $etag) {
                    $response->setStatusCode(304);
                    $response->setContent('');
                }
            } else {
                $response->headers->set('Cache-Control', 'no-cache, private');
            }

            $response->headers->set('X-Content-Type-Options', 'nosniff');
        }

        return $response;
    }

    /**
     * Auto inject loading="lazy" and decoding="async" to <img> tags without loading attribute.
     */
    private function injectLazyLoading(string $html): string
    {
        return preg_replace_callback(
            '/<img\b(?![^>]*\bloading=)([^>]*)\/?>/i',
            function ($m) {
                $attributes = $m[1];
                return '<img loading="lazy" decoding="async" ' . trim($attributes) . '>';
            },
            $html
        );
    }

    /**
     * Rewrite /storage/.../file.png|jpg to .webp if the .webp file exists in storage.
     */
    private function rewriteWebpImages(string $html): string
    {
        return preg_replace_callback(
            '/src=["\']([^"\']+\/storage\/([^"\']+\.(?:png|jpg|jpeg)))["\']/i',
            function ($m) {
                $fullUrl = $m[1];
                $relativePath = $m[2];
                $webpPath = preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $relativePath);

                if (file_exists(public_path('storage/' . $webpPath))) {
                    $webpUrl = str_replace($relativePath, $webpPath, $fullUrl);
                    return 'src="' . $webpUrl . '"';
                }

                return $m[0];
            },
            $html
        );
    }

    /**
     * Minify HTML output safely.
     */
    private function minifyHtml(string $html): string
    {
        $placeholders = [];
        $i = 0;

        // Protect <pre>
        $html = preg_replace_callback('/<pre\b[^>]*>.*?<\/pre>/is', function ($m) use (&$placeholders, &$i) {
            $key = "%%PROTECTED_{$i}%%";
            $placeholders[$key] = $m[0];
            $i++;
            return $key;
        }, $html);

        // Protect <script>
        $html = preg_replace_callback('/<script\b[^>]*>.*?<\/script>/is', function ($m) use (&$placeholders, &$i) {
            $key = "%%PROTECTED_{$i}%%";
            $placeholders[$key] = $m[0];
            $i++;
            return $key;
        }, $html);

        // Protect <style>
        $html = preg_replace_callback('/<style\b[^>]*>.*?<\/style>/is', function ($m) use (&$placeholders, &$i) {
            $key = "%%PROTECTED_{$i}%%";
            $placeholders[$key] = $m[0];
            $i++;
            return $key;
        }, $html);

        // Protect <textarea>
        $html = preg_replace_callback('/<textarea\b[^>]*>.*?<\/textarea>/is', function ($m) use (&$placeholders, &$i) {
            $key = "%%PROTECTED_{$i}%%";
            $placeholders[$key] = $m[0];
            $i++;
            return $key;
        }, $html);

        // Remove HTML comments (except conditional ones)
        $html = preg_replace('/<!--(?!\[if).*?-->/s', '', $html);

        // Compress whitespace between HTML tags
        $html = preg_replace('/\s{2,}/s', ' ', $html);
        $html = preg_replace('/>\s+</s', '><', $html);

        // Restore protected tags
        if (!empty($placeholders)) {
            $html = str_replace(array_keys($placeholders), array_values($placeholders), $html);
        }

        return trim($html);
    }

    /**
     * Obfuscate contact links (mailto, tel, wa.me) and visible email/phone text in <body>
     * so non-JS scrapers (Python requests/BeautifulSoup/curl) cannot harvest contact info.
     */
    private function protectContacts(string $html): string
    {
        $bodyPos = stripos($html, '<body');
        if ($bodyPos === false) {
            return $html;
        }

        $head = substr($html, 0, $bodyPos);
        $body = substr($html, $bodyPos);

        $key = substr(bin2hex(random_bytes(6)), 0, 10);
        $encode = static function (string $plain) use ($key): string {
            $out = '';
            $kLen = strlen($key);
            $pLen = strlen($plain);
            for ($i = 0; $i < $pLen; $i++) {
                $out .= chr(ord($plain[$i]) ^ ord($key[$i % $kLen]));
            }
            return base64_encode($out);
        };

        $protected = [];
        $idx = 0;
        $body = preg_replace_callback('/<(script|style|textarea|pre|noscript)\b[^>]*>.*?<\/\1>/is', function ($m) use (&$protected, &$idx) {
            $token = "%%PJ_CONTACT_SAFE_{$idx}%%";
            $protected[$token] = $m[0];
            $idx++;
            return $token;
        }, $body);

        // 1. Obfuscate href="mailto:...", href="tel:...", href="https://wa.me/..."
        $body = preg_replace_callback(
            '/\bhref=(["\'])((?:mailto:|tel:|https?:\/\/(?:www\.)?wa\.me\/)[^"\']+)\1/i',
            function ($m) use ($encode) {
                $enc = $encode(html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                return 'href="#contact" data-pj-c="' . $enc . '"';
            },
            $body
        );

        // 2. Obfuscate visible email & Indonesian phone numbers in text nodes only
        $body = preg_replace_callback(
            '/>([^<]+)</',
            function ($m) use ($encode) {
                $text = $m[1];
                if (trim($text) === '') {
                    return $m[0];
                }

                // Mask email addresses
                $text = preg_replace_callback(
                    '/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/',
                    fn ($em) => '<span class="pj-c-mask" data-pj-t="' . $encode($em[0]) . '"></span>',
                    $text
                );

                // Mask phone / WhatsApp numbers (min 9 digits)
                $text = preg_replace_callback(
                    '/(?:\+62|62|0|\(0\d{2,3}\))[\s\-]?(?:[0-9][\s\-]?){7,13}[0-9]/',
                    function ($ph) use ($encode) {
                        $digits = preg_replace('/\D+/', '', $ph[0]);
                        if (strlen($digits) < 9 || strlen($digits) > 15) {
                            return $ph[0];
                        }
                        return '<span class="pj-c-mask" data-pj-t="' . $encode($ph[0]) . '"></span>';
                    },
                    $text
                );

                return '>' . $text . '<';
            },
            $body
        );

        if (!empty($protected)) {
            $body = str_replace(array_keys($protected), array_values($protected), $body);
        }

        $decoder = '<script>(function(){var k=' . json_encode($key) . ';function d(b){try{var s=atob(b),o="",i=0;for(;i<s.length;i++){o+=String.fromCharCode(s.charCodeAt(i)^k.charCodeAt(i%k.length));}return o;}catch(e){return "";}}function h(){document.querySelectorAll("[data-pj-c]").forEach(function(el){var v=d(el.getAttribute("data-pj-c"));if(v)el.setAttribute("href",v);el.removeAttribute("data-pj-c");});document.querySelectorAll("[data-pj-t]").forEach(function(el){var v=d(el.getAttribute("data-pj-t"));if(v)el.textContent=v;el.removeAttribute("data-pj-t");});}window.__pjHydrateContacts=h;if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",h);}else{h();}})();</script>';

        if (stripos($body, '</body>') !== false) {
            $body = preg_replace('/<\/body>/i', $decoder . '</body>', $body, 1);
        } else {
            $body .= $decoder;
        }

        return $head . $body;
    }
}
