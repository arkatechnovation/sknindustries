<?php

function skn_content_links(string $html): string
{
    // Keep editor markup, asset paths, query strings and fragments intact.
    $pattern = <<<'REGEX'
~(<a\b[^>]*?\shref\s*=\s*["']?\s*(?:(?:https?:)?//(?:www\.)?sknindustries\.com/|/|(?:\.\.?/)*))((?:blog-detail-|product-details-|categories-details-)[^"'?\#\s<>/]+|[a-z0-9_-]+(?:\.php)?)(?=/?[?\#"' \t\r\n>]|$)~i
REGEX;
    return preg_replace_callback($pattern, static function ($match) {
        return $match[1] . strtolower($match[2]);
    }, $html) ?? $html;
}
