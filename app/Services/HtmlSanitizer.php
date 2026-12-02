<?php

namespace App\Services;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = '<p><br><h2><h3><h4><ul><ol><li><strong><b><em><i><u><blockquote>';

    /**
     * Bersihkan konten artikel dari tag/atribut berbahaya untuk mencegah XSS.
     */
    public static function clean(string $html): string
    {
        $stripped = strip_tags($html, self::ALLOWED_TAGS);

        // Hapus semua atribut HTML agar tidak ada event handler (onload, onclick, style berbahaya, dll.)
        return preg_replace('/<([a-z0-9]+)\b[^>]*>/i', '<$1>', $stripped) ?? $stripped;
    }
}
