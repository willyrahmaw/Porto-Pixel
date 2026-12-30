<?php

use App\Support\AutoTranslator;

if (! function_exists('tr')) {
    function tr(?string $text): string
    {
        return AutoTranslator::t($text);
    }
}

if (! function_exists('tr_html')) {
    function tr_html(?string $html): string
    {
        return AutoTranslator::html($html);
    }
}
