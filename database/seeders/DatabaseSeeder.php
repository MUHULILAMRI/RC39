<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rentalcar39.com'],
            [
                'name' => 'Admin RC 39',
                'password' => Hash::make('rc39admin123'),
            ]
        );

        $settingsKeys = [
            'brand',
            'contact',
            'services',
            'why_choose_us',
            'about',
            'gallery',
            'testimonials',
            'faq',
        ];

        foreach ($settingsKeys as $key) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => config("rc39.{$key}", [])]
            );
        }

        SiteSetting::firstOrCreate(
            ['key' => 'appearance'],
            [
                'value' => [
                    'primary_color' => '#0B2A5B',
                    'primary_hover_color' => '#153D78',
                    'accent_color' => '#A9C5EB',
                    'display_font' => 'Outfit',
                    'body_font' => 'Plus Jakarta Sans',
                    'default_theme' => 'system',
                ],
            ]
        );

        if (Vehicle::count() === 0) {
            foreach (config('vehicles', []) as $index => $item) {
                Vehicle::create([
                    'slug' => $item['slug'],
                    'name' => $item['name'],
                    'brand' => $item['brand'],
                    'type' => $item['type'] ?? null,
                    'category' => $item['category'],
                    'year' => $item['year'],
                    'capacity' => $item['capacity'],
                    'transmission' => $item['transmission'],
                    'fuel' => $item['fuel'],
                    'luggage' => $item['luggage'] ?? null,
                    'services' => $item['services'] ?? [],
                    'featured' => (bool) ($item['featured'] ?? false),
                    'short_description' => $item['short_description'] ?? null,
                    'description' => $item['description'] ?? null,
                    'features' => $item['features'] ?? [],
                    'image' => $item['image'],
                    'gallery' => $item['gallery'] ?? [$item['image']],
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
