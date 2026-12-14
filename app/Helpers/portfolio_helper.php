<?php

if (! function_exists('icon_svg')) {
    /** Renders a skill icon by key from Config\Portfolio::$icons. */
    function icon_svg(string $key): string
    {
        $icons = config('Portfolio')->icons;
        $inner = $icons[$key] ?? $icons['code'];

        return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
    }
}

if (! function_exists('text_lines')) {
    /** Splits a textarea value into its non-empty lines. */
    function text_lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text)), 'strlen'));
    }
}

if (! function_exists('text_paragraphs')) {
    /** Splits text into paragraphs on blank lines. */
    function text_paragraphs(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) $text)), 'strlen'));
    }
}

if (! function_exists('rich_text')) {
    /** Escapes text, then turns **bold** into <strong>. Nothing else is allowed. */
    function rich_text(string $text): string
    {
        return preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', esc($text));
    }
}

if (! function_exists('asset_url')) {
    /** URL for a stored file path such as "assets/profile.jpg" or "uploads/x.pdf". */
    function asset_url(?string $path): string
    {
        return base_url(ltrim((string) $path, '/'));
    }
}

if (! function_exists('versioned_asset')) {
    /**
     * URL for a CSS/JS file in public/ with ?v=<last modified time>, so browsers
     * fetch the new file as soon as it changes instead of using an old cached copy.
     */
    function versioned_asset(string $path): string
    {
        $path = ltrim($path, '/');
        $file = FCPATH . $path;

        return base_url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (! function_exists('delete_upload')) {
    /**
     * Deletes a file previously uploaded through the admin area.
     * Only paths inside public/uploads/ are touched; shipped assets are never deleted.
     */
    function delete_upload(?string $path): void
    {
        $path = (string) $path;

        if (! str_starts_with($path, 'uploads/')) {
            return;
        }

        $full = realpath(FCPATH . $path);
        $dir  = realpath(FCPATH . 'uploads');

        if ($full !== false && $dir !== false && str_starts_with($full, $dir . DIRECTORY_SEPARATOR) && is_file($full)) {
            unlink($full);
        }
    }
}
