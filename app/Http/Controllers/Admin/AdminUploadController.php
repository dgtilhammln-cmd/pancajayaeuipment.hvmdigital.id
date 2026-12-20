<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminUploadController extends Controller
{
    use HandlesImageUpload;

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file->isValid()) {
                $path = $this->storeWebP($file, 'uploads/editor', 1200, 800, 85);
                return response()->json([
                    'url' => asset('storage/' . $path)
                ]);
            }
        }
        return response()->json(['error' => 'No image found'], 400);
    }

    public function fetchExternalImage(Request $request)
    {
        $url = trim((string) $request->input('url', ''));
        if ($url === '') {
            return response()->json(['error' => 'URL gambar kosong'], 422);
        }

        $path = $this->downloadOrDecodeImageToWebP($url, 'uploads/editor');
        if (!$path) {
            return response()->json(['error' => 'Gagal mengunduh atau mengonversi gambar'], 422);
        }

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }

    public function cleanHotlinks(Request $request)
    {
        $html = (string) $request->input('html', '');
        if ($html === '') {
            return response()->json(['html' => '', 'cleaned' => 0, 'failed' => 0]);
        }

        $result = $this->cleanHotlinkImages($html, $request->getHost());
        return response()->json($result);
    }
}
