<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

/**
 * Native GD-based image processing trait.
 * No Intervention Image dependency — works reliably on all environments.
 */
trait HandlesImageUpload
{
    /**
     * Prepare environment for image processing (prevent OOM crashes)
     */
    private function prepareGdEnvironment(): void
    {
        @ini_set('memory_limit', '512M');
        @ini_set('max_execution_time', '300');
    }

    /**
     * Load GD image resource from UploadedFile regardless of mime type
     */
    private function gdLoad(UploadedFile $file)
    {
        $this->prepareGdEnvironment();
        $path = $file->getRealPath();
        $mime = $file->getMimeType() ?: mime_content_type($path);

        return match (true) {
            str_contains($mime, 'jpeg'), str_contains($mime, 'jpg') => @imagecreatefromjpeg($path),
            str_contains($mime, 'png')  => @imagecreatefrompng($path),
            str_contains($mime, 'webp') => @imagecreatefromwebp($path),
            str_contains($mime, 'gif')  => @imagecreatefromgif($path),
            str_contains($mime, 'bmp')  => @imagecreatefrombmp($path),
            default                     => @imagecreatefromjpeg($path) ?: @imagecreatefrompng($path),
        };
    }

    /**
     * Scale image down to max dimensions (keep aspect ratio)
     */
    private function gdScaleDown($src, int $maxW, int $maxH)
    {
        if (!$src) return false;
        $origW = imagesx($src);
        $origH = imagesy($src);

        if ($origW <= $maxW && $origH <= $maxH) {
            return $src;
        }

        $ratio = min($maxW / $origW, $maxH / $origH);
        $newW  = (int) round($origW * $ratio);
        $newH  = (int) round($origH * $ratio);

        $dst = imagecreatetruecolor($newW, $newH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($src);
        return $dst;
    }

    /**
     * Crop to square from center, then resize
     */
    private function gdSquareCrop($src, int $size)
    {
        if (!$src) return false;
        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $x = (int)(($w - $side) / 2);
        $y = (int)(($h - $side) / 2);

        $sq = imagecreatetruecolor($size, $size);
        imagealphablending($sq, false);
        imagesavealpha($sq, true);
        imagecopyresampled($sq, $src, 0, 0, $x, $y, $size, $size, $side, $side);
        imagedestroy($src);
        return $sq;
    }

    /**
     * Encode GD image to WebP string
     */
    private function gdEncodeWebP($img, int $quality): string
    {
        if (!$img) {
            throw new \Exception("Gagal memproses gambar. Pastikan file valid.");
        }
        
        $tempDir = sys_get_temp_dir();
        $tempPath = $tempDir . '/webp_' . uniqid() . '.webp';
        
        try {
            $success = @imagewebp($img, $tempPath, $quality);
            if ($success && file_exists($tempPath) && filesize($tempPath) > 0) {
                $data = file_get_contents($tempPath);
            } else {
                ob_start();
                @imagejpeg($img, null, $quality);
                $data = ob_get_clean();
            }
        } catch (\Throwable $e) {
            ob_start();
            @imagejpeg($img, null, $quality);
            $data = ob_get_clean();
        } finally {
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
            if (is_resource($img) || (is_object($img) && $img instanceof \GdImage)) {
                imagedestroy($img);
            }
        }
        
        return (string) $data;
    }

    /**
     * Store uploaded image as WebP (scaled down)
     */
    protected function storeWebP(UploadedFile $file, string $folder, int $maxW = 1200, int $maxH = 800, int $quality = 88): string
    {
        $this->prepareGdEnvironment();
        $mime = (string) $file->getMimeType();
        $ext = strtolower($file->getClientOriginalExtension());
        
        if (str_contains($mime, 'svg') || $ext === 'svg') {
            $filename = $folder . '/' . Str::random(16) . '.svg';
            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            return $filename;
        }

        $img = $this->gdLoad($file);
        if (!$img) {
            // Fallback: Store original file directly if GD fails to parse
            $filename = $folder . '/' . Str::random(16) . '.' . ($ext ?: 'jpg');
            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            return $filename;
        }

        $img  = $this->gdScaleDown($img, $maxW, $maxH);
        $webp = $this->gdEncodeWebP($img, $quality);
        $filename = $folder . '/' . Str::random(16) . '.webp';
        Storage::disk('public')->put($filename, $webp);
        return $filename;
    }

    /**
     * Store uploaded image as square WebP (for avatars/logos)
     */
    protected function storeWebPSquare(UploadedFile $file, string $folder, int $size = 200, int $quality = 88): string
    {
        $this->prepareGdEnvironment();
        $mime = (string) $file->getMimeType();
        $ext = strtolower($file->getClientOriginalExtension());
        
        if (str_contains($mime, 'svg') || $ext === 'svg') {
            $filename = $folder . '/' . Str::random(12) . '.svg';
            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            return $filename;
        }

        $img = $this->gdLoad($file);
        if (!$img) {
            $filename = $folder . '/' . Str::random(12) . '.' . ($ext ?: 'jpg');
            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            return $filename;
        }

        $img  = $this->gdSquareCrop($img, $size);
        $webp = $this->gdEncodeWebP($img, $quality);
        $filename = $folder . '/' . Str::random(12) . '.webp';
        Storage::disk('public')->put($filename, $webp);
        return $filename;
    }

    /**
     * Store uploaded image as WebP sized for OG (1200x630)
     */
    protected function storeOgWebP(UploadedFile $file, string $folder, int $quality = 85): string
    {
        $this->prepareGdEnvironment();
        if (str_contains((string) $file->getMimeType(), 'svg')) {
            $filename = $folder . '/og_' . Str::random(12) . '.svg';
            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            return $filename;
        }

        $img = $this->gdLoad($file);
        if (!$img) {
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = $folder . '/og_' . Str::random(12) . '.' . ($ext ?: 'jpg');
            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            return $filename;
        }

        $img  = $this->gdScaleDown($img, 1200, 630);
        $webp = $this->gdEncodeWebP($img, $quality);
        $filename = $folder . '/og_' . Str::random(12) . '.webp';
        Storage::disk('public')->put($filename, $webp);
        return $filename;
    }

    /**
     * Store raw binary image data as WebP (for hotlink cleaning / base64 paste)
     */
    protected function storeRawImageAsWebP(string $binary, string $folder = 'uploads/editor', int $maxW = 1200, int $maxH = 800, int $quality = 85): ?string
    {
        if ($binary === '') {
            return null;
        }

        $this->prepareGdEnvironment();
        $img = @imagecreatefromstring($binary);
        if (!$img) {
            return null;
        }

        $img  = $this->gdScaleDown($img, $maxW, $maxH);
        $webp = $this->gdEncodeWebP($img, $quality);
        if (!$webp) {
            return null;
        }

        $filename = $folder . '/' . Str::random(16) . '.webp';
        Storage::disk('public')->put($filename, $webp);
        return $filename;
    }

    /**
     * Download external image URL or decode data:image base64 and store locally as WebP.
     */
    protected function downloadOrDecodeImageToWebP(string $src, string $folder = 'uploads/editor'): ?string
    {
        $src = trim($src);
        if ($src === '') {
            return null;
        }

        if (preg_match('/^data:image\/[a-zA-Z0-9.+-]+;base64,(.+)$/s', $src, $m)) {
            $binary = base64_decode($m[1], true);
            if ($binary === false || strlen($binary) > 8 * 1024 * 1024) {
                return null;
            }
            return $this->storeRawImageAsWebP($binary, $folder);
        }

        if (!preg_match('/^https?:\/\//i', $src)) {
            return null;
        }

        $host = parse_url($src, PHP_URL_HOST);
        if (!$host) {
            return null;
        }
        $ip = gethostbyname($host);
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return null;
        }

        try {
            $res = \Illuminate\Support\Facades\Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; PJE-MediaBot/1.0)'])
                ->get($src);

            if (!$res->successful()) {
                return null;
            }

            $body = $res->body();
            if ($body === '' || strlen($body) > 8 * 1024 * 1024) {
                return null;
            }

            return $this->storeRawImageAsWebP($body, $folder);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Clean hotlinked external & base64 images in HTML body by mirroring them to local WebP storage.
     */
    protected function cleanHotlinkImages(string $html, ?string $localHost = null): array
    {
        $localHost = strtolower($localHost ?: (parse_url(config('app.url'), PHP_URL_HOST) ?? ''));
        $cleaned = 0;
        $failed = 0;
        $cache = [];

        $updatedHtml = preg_replace_callback('/(<img\b[^>]*?\bsrc\s*=\s*)(["\'])([^"\']+)\2/i', function ($matches) use ($localHost, &$cleaned, &$failed, &$cache) {
            $prefix = $matches[1];
            $quote  = $matches[2];
            $src    = html_entity_decode($matches[3], ENT_QUOTES, 'UTF-8');

            $isData = str_starts_with(strtolower($src), 'data:image/');
            $isHttp = (bool) preg_match('/^https?:\/\//i', $src);

            if (!$isData && !$isHttp) {
                return $matches[0];
            }

            if ($isHttp) {
                $host = strtolower(parse_url($src, PHP_URL_HOST) ?? '');
                if ($host === '' || ($localHost !== '' && $host === $localHost)) {
                    return $matches[0];
                }
            }

            if (array_key_exists($src, $cache)) {
                $localUrl = $cache[$src];
            } else {
                $storedPath = $this->downloadOrDecodeImageToWebP($src, 'uploads/editor');
                $localUrl = $storedPath ? asset('storage/' . $storedPath) : null;
                $cache[$src] = $localUrl;
            }

            if ($localUrl) {
                $cleaned++;
                return $prefix . $quote . e($localUrl) . $quote;
            }

            $failed++;
            return $matches[0];
        }, $html);

        return [
            'html'    => $updatedHtml ?? $html,
            'cleaned' => $cleaned,
            'failed'  => $failed,
        ];
    }

    /**
     * Delete file from public storage safely
     */
    protected function deleteStorageFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
