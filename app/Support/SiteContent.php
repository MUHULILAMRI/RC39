<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteContent
{
    public const AVAILABLE_FONTS = [
        'Outfit' => 'Outfit (Modern Geometric)',
        'Plus Jakarta Sans' => 'Plus Jakarta Sans (Clean Modern)',
        'Space Grotesk' => 'Space Grotesk (Tech Automotive)',
        'Syne' => 'Syne (Bold Editorial)',
        'Poppins' => 'Poppins (Friendly Geometric)',
        'Manrope' => 'Manrope (Minimalist)',
        'Inter' => 'Inter (Crisp Neutral)',
        'DM Sans' => 'DM Sans (Soft Modern)',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $fallback = $default ?? config("rc39.{$key}", []);

        try {
            if (!Schema::hasTable('site_settings')) {
                return $fallback;
            }

            $all = Cache::remember('rc39_site_settings', 300, function () {
                return SiteSetting::query()->pluck('value', 'key')->all();
            });

            if (array_key_exists($key, $all) && $all[$key] !== null) {
                return $all[$key];
            }

            return $fallback;
        } catch (Throwable) {
            return $fallback;
        }
    }

    public static function set(string $key, mixed $value): void
    {
        SiteSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('rc39_site_settings');
    }

    public static function appearance(): array
    {
        $defaults = [
            'primary_color' => '#0B2A5B',
            'primary_hover_color' => '#153D78',
            'accent_color' => '#A9C5EB',
            'display_font' => 'Outfit',
            'body_font' => 'Plus Jakarta Sans',
            'default_theme' => 'system',
        ];

        $saved = self::get('appearance', $defaults);

        return array_merge($defaults, is_array($saved) ? $saved : []);
    }

    public static function googleFontsUrl(): string
    {
        $app = self::appearance();
        $fonts = array_unique([$app['display_font'], $app['body_font']]);
        $families = array_map(
            fn (string $f) => 'family=' . str_replace(' ', '+', $f) . ':wght@400;500;600;700;800',
            $fonts
        );

        return 'https://fonts.googleapis.com/css2?' . implode('&', $families) . '&display=swap';
    }
}
