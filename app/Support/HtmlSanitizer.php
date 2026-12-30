<?php

namespace App\Support;

class HtmlSanitizer
{
    public static function cleanAbout(?string $html): string
    {
        $clean = strip_tags((string) $html, '<b><strong><i><em><u><br><p><span><a>');

        // Strip inline JS event handlers (onclick, onload, etc.)
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;

        // Block javascript: or data: URIs in href/src
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data):[^"\']*\2/i', '$1="#"', $clean) ?? $clean;

        return $clean;
    }
}
