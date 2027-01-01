<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('bn_digits')) {
    /** Convert ASCII digits to Bengali digits for display. */
    function bn_digits(string|int|float $value): string
    {
        return strtr((string) $value, ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯']);
    }
}

if (! function_exists('taka')) {
    /** Format an amount as ৳১,১৫০ (Bengali digits, no decimals when whole). */
    function taka(float|int|string|null $amount, bool $bengali = true): string
    {
        $amount = (float) $amount;
        $formatted = number_format($amount, fmod($amount, 1.0) == 0.0 ? 0 : 2);
        $symbol = setting('store.currency_symbol', '৳');

        return $symbol.($bengali ? bn_digits($formatted) : $formatted);
    }
}

if (! function_exists('inline_css')) {
    /** A stylesheet from /public, without comments and line breaks, for a <style> tag. */
    function inline_css(string $file): string
    {
        $css = preg_replace('~/\*.*?\*/~s', '', (string) file_get_contents(public_path($file)));

        return trim(preg_replace('~\s*\n\s*~', '', $css));
    }
}

if (! function_exists('small_srcset')) {
    /**
     * srcset for a picture that has smaller copies in public/images/sm (name-240.webp, name-360.webp …).
     * Without such copies it returns '' and the original is used. $width = width of the original.
     */
    function small_srcset(string $url, int $width): string
    {
        $name = pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_FILENAME);
        $set = [];
        foreach ([96, 180, 240, 280, 360, 400, 480, 640] as $w) {
            $file = "images/sm/{$name}-{$w}.webp";
            if ($w < $width && is_file(public_path($file))) {
                $set[] = asset($file)." {$w}w";
            }
        }

        return $set ? implode(', ', $set).", {$url} {$width}w" : '';
    }
}

if (! function_exists('hero_font_css')) {
    /**
     * The small inline font for the hero text, so the first screen does not jump when the full font arrives.
     * It contains only the letter shapes of the current text. After a text change it is left out: the full font is used.
     */
    function hero_font_css(): string
    {
        $css = (string) file_get_contents(public_path('css/hero-font.css'));
        $view = preg_replace('~\{\{--.*?--\}\}|<!--.*?-->~s', '', (string) file_get_contents(resource_path('views/landing/hero.blade.php')));
        preg_match_all('/[\x{0964}\x{0965}\x{0980}-\x{09FF}\x{200C}\x{200D}]+/u', $view, $words);

        return str_contains($css, 'text:'.md5(implode(' ', $words[0]))) ? inline_css('css/hero-font.css') : '';
    }
}
