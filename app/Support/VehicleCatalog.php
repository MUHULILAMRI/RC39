<?php

namespace App\Support;

use App\Models\Vehicle;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class VehicleCatalog
{
    public static function all(): Collection
    {
        try {
            if (Schema::hasTable('vehicles') && Vehicle::query()->exists()) {
                return Vehicle::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(fn (Vehicle $v) => [
                        'id' => $v->id,
                        'slug' => $v->slug,
                        'name' => $v->name,
                        'brand' => $v->brand,
                        'type' => $v->type,
                        'category' => $v->category,
                        'year' => $v->year,
                        'capacity' => $v->capacity,
                        'transmission' => $v->transmission,
                        'fuel' => $v->fuel,
                        'luggage' => $v->luggage,
                        'services' => $v->services ?? [],
                        'featured' => (bool) $v->featured,
                        'short_description' => $v->short_description,
                        'description' => $v->description,
                        'features' => $v->features ?? [],
                        'image' => $v->image,
                        'gallery' => $v->gallery ?? [$v->image],
                    ]);
            }
        } catch (Throwable) {
            // Fallback to config
        }

        return collect(config('vehicles', []));
    }

    public static function featured(int $limit = 3): Collection
    {
        $all = self::all();
        $featured = $all->where('featured', true)->values();

        if ($featured->count() < $limit) {
            $remaining = $all->where('featured', '!=', true)->take($limit - $featured->count());
            $featured = $featured->merge($remaining)->values();
        }

        return $featured->take($limit);
    }

    public static function findBySlug(string $slug): ?array
    {
        return self::all()->firstWhere('slug', $slug);
    }

    public static function related(array $vehicle, int $limit = 3): Collection
    {
        $others = self::all()->where('slug', '!=', $vehicle['slug']);
        $sameCategory = $others->where('category', $vehicle['category'])->values();

        if ($sameCategory->count() >= $limit) {
            return $sameCategory->take($limit);
        }

        $fallback = $others->where('category', '!=', $vehicle['category'])
            ->take($limit - $sameCategory->count());

        return $sameCategory->merge($fallback)->values();
    }

    public static function categories(): array
    {
        $order = ['City Car', 'MPV', 'SUV', 'Family Car', 'Premium'];
        $existing = self::all()->pluck('category')->unique()->values()->all();

        $ordered = array_values(array_intersect($order, $existing));
        $extra = array_values(array_diff($existing, $order));

        return array_merge($ordered, $extra);
    }

    public static function filter(array $params): Collection
    {
        $items = self::all();

        $search = trim((string) ($params['q'] ?? ''));
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $items = $items->filter(function (array $v) use ($needle) {
                return str_contains(mb_strtolower($v['name']), $needle)
                    || str_contains(mb_strtolower($v['brand']), $needle)
                    || str_contains(mb_strtolower($v['category']), $needle);
            });
        }

        $category = trim((string) ($params['category'] ?? ''));
        if ($category !== '' && $category !== 'all') {
            $items = $items->where('category', $category);
        }

        $service = trim((string) ($params['service'] ?? ''));
        if ($service !== '' && $service !== 'all') {
            $items = $items->filter(fn (array $v) => in_array($service, $v['services'] ?? [], true));
        }

        $sort = (string) ($params['sort'] ?? 'name-asc');
        $items = match ($sort) {
            'year-desc' => $items->sortByDesc('year'),
            'capacity-desc' => $items->sortByDesc('capacity'),
            default => $items->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
        };

        return $items->values();
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $contact = SiteContent::get('contact');
        $number = preg_replace('/\D+/', '', (string) ($contact['whatsapp'] ?? '6281234567890'));
        $base = 'https://wa.me/' . $number;

        if ($message !== null && $message !== '') {
            return $base . '?text=' . rawurlencode($message);
        }

        return $base;
    }

    public static function formatPrice(?int $price): string
    {
        if ($price === null) {
            return 'Hubungi Kami';
        }

        return 'Rp ' . number_format($price, 0, ',', '.');
    }
}
