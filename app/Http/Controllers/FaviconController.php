<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Response;

class FaviconController extends Controller
{
    /**
     * Always serve the uploaded favicon as a circle: the image is
     * center-cropped to a square and the corners are made transparent,
     * so a square/box upload never shows as a box in the browser tab.
     * Works for an already-uploaded favicon too, no re-upload needed.
     */
    public function __invoke(): Response
    {
        $favicon = '';
        try {
            $favicon = (string) Setting::get('company_favicon', '');
        } catch (\Throwable) {
        }

        $path = $favicon ? public_path($favicon) : '';
        if (! $path || ! is_file($path)) {
            return response(file_get_contents(public_path('images/favicon.svg')), 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            $data = 'data:image/svg+xml;base64,'.base64_encode(file_get_contents($path));
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
                .'<defs><clipPath id="c"><circle cx="50" cy="50" r="50"/></clipPath></defs>'
                .'<image href="'.$data.'" width="100" height="100" preserveAspectRatio="xMidYMid slice" clip-path="url(#c)"/></svg>';

            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        $src = @imagecreatefromstring(file_get_contents($path));
        if ($src === false) {
            return response(file_get_contents(public_path('images/favicon.svg')), 200, [
                'Content-Type' => 'image/svg+xml',
            ]);
        }

        $size = 192;
        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $out = imagecreatetruecolor($size, $size);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        imagecopyresampled($out, $src, 0, 0, (int) (($w - $side) / 2), (int) (($h - $side) / 2), $size, $size, $side, $side);

        // Transparent corners: keep only the inscribed circle.
        $center = $size / 2;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $dx = $x + 0.5 - $center;
                $dy = $y + 0.5 - $center;
                if (($dx * $dx + $dy * $dy) > $center * $center) {
                    imagesetpixel($out, $x, $y, imagecolorallocatealpha($out, 0, 0, 0, 127));
                }
            }
        }

        ob_start();
        imagepng($out);
        $png = ob_get_clean();
        imagedestroy($src);
        imagedestroy($out);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
