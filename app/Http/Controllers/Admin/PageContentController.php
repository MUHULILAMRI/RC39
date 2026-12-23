<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageContentController extends Controller
{
    private const SECTIONS = [
        'home' => 'Brand & Hero (Home)',
        'services' => 'Layanan (Lepas Kunci & Sopir)',
        'why-us' => 'Keunggulan (Why Choose Us)',
        'gallery' => 'Galeri Foto',
        'testimonials' => 'Testimoni Pelanggan',
        'faq' => 'FAQ',
        'about' => 'Tentang Kami',
        'contact' => 'Kontak & Google Maps',
    ];

    public function edit(string $section): View
    {
        abort_unless(array_key_exists($section, self::SECTIONS), 404);

        $keyMap = [
            'home' => 'brand',
            'services' => 'services',
            'why-us' => 'why_choose_us',
            'gallery' => 'gallery',
            'testimonials' => 'testimonials',
            'faq' => 'faq',
            'about' => 'about',
            'contact' => 'contact',
        ];

        return view('admin.pages.edit', [
            'section' => $section,
            'sectionTitle' => self::SECTIONS[$section],
            'sections' => self::SECTIONS,
            'data' => SiteContent::get($keyMap[$section], []),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        abort_unless(array_key_exists($section, self::SECTIONS), 404);

        match ($section) {
            'home' => $this->updateHome($request),
            'services' => $this->updateServices($request),
            'why-us' => $this->updateWhyUs($request),
            'gallery' => $this->updateGallery($request),
            'testimonials' => $this->updateTestimonials($request),
            'faq' => $this->updateFaq($request),
            'about' => $this->updateAbout($request),
            'contact' => $this->updateContact($request),
        };

        return back()->with('success', 'Konten halaman "' . self::SECTIONS[$section] . '" berhasil diperbarui.');
    }

    private function updateHome(Request $request): void
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'short_name' => ['required', 'string', 'max:30'],
            'tagline' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:500'],
            'hero_headline' => ['required', 'string', 'max:150'],
            'hero_description' => ['required', 'string', 'max:500'],
            'hero_image' => ['required', 'string', 'max:255'],
            'hero_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = $validated['hero_image'];
        if ($request->hasFile('hero_image_file')) {
            $imagePath = $this->storeUpload($request->file('hero_image_file'), 'hero');
        }

        unset($validated['hero_image_file']);
        $validated['hero_image'] = $imagePath;

        SiteContent::set('brand', $validated);
    }

    private function updateServices(Request $request): void
    {
        $items = $request->input('services', []);
        $clean = [];
        foreach ($items as $item) {
            if (empty($item['title'])) {
                continue;
            }
            $highlights = array_values(array_filter(array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', (string) ($item['highlights_text'] ?? ''))
            )));
            $clean[] = [
                'slug' => $item['slug'] ?: Str::slug($item['title']),
                'title' => trim($item['title']),
                'short_label' => trim($item['short_label'] ?? $item['title']),
                'icon' => trim($item['icon'] ?? 'car'),
                'description' => trim($item['description'] ?? ''),
                'highlights' => $highlights,
            ];
        }

        SiteContent::set('services', $clean);
    }

    private function updateWhyUs(Request $request): void
    {
        $items = $request->input('items', []);
        $clean = [];
        foreach ($items as $item) {
            if (empty(trim((string) ($item['title'] ?? '')))) {
                continue;
            }
            $clean[] = [
                'icon' => trim($item['icon'] ?? 'shield-check'),
                'title' => trim($item['title']),
                'description' => trim($item['description'] ?? ''),
            ];
        }

        SiteContent::set('why_choose_us', $clean);
    }

    private function updateGallery(Request $request): void
    {
        $items = $request->input('gallery', []);
        $files = $request->file('gallery_files', []);
        $clean = [];

        foreach ($items as $idx => $item) {
            if (!empty($item['_delete'])) {
                continue;
            }
            $image = trim((string) ($item['image'] ?? ''));
            if (isset($files[$idx]) && $files[$idx]) {
                $image = $this->storeUpload($files[$idx], 'gallery');
            }
            if ($image === '' || empty(trim((string) ($item['title'] ?? '')))) {
                continue;
            }
            $clean[] = [
                'image' => $image,
                'title' => trim($item['title']),
                'category' => trim($item['category'] ?? 'Armada'),
                'alt' => trim($item['alt'] ?? $item['title']),
            ];
        }

        SiteContent::set('gallery', $clean);
    }

    private function updateTestimonials(Request $request): void
    {
        $items = $request->input('testimonials', []);
        $clean = [];

        foreach ($items as $item) {
            if (!empty($item['_delete'])) {
                continue;
            }
            if (empty(trim((string) ($item['name'] ?? ''))) || empty(trim((string) ($item['review'] ?? '')))) {
                continue;
            }
            $clean[] = [
                'name' => trim($item['name']),
                'review' => trim($item['review']),
                'rating' => !empty($item['rating']) ? (int) $item['rating'] : null,
            ];
        }

        SiteContent::set('testimonials', $clean);
    }

    private function updateFaq(Request $request): void
    {
        $items = $request->input('faq', []);
        $clean = [];

        foreach ($items as $item) {
            if (!empty($item['_delete'])) {
                continue;
            }
            if (empty(trim((string) ($item['question'] ?? ''))) || empty(trim((string) ($item['answer'] ?? '')))) {
                continue;
            }
            $clean[] = [
                'question' => trim($item['question']),
                'answer' => trim($item['answer']),
            ];
        }

        SiteContent::set('faq', $clean);
    }

    private function updateAbout(Request $request): void
    {
        $validated = $request->validate([
            'headline' => ['required', 'string', 'max:200'],
            'intro' => ['required', 'string', 'max:1000'],
            'story' => ['required', 'string', 'max:2000'],
            'vision' => ['required', 'string', 'max:1000'],
            'missions_text' => ['required', 'string'],
        ]);

        $missions = array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', $validated['missions_text'])
        )));

        $values = [];
        foreach ($request->input('values', []) as $val) {
            if (empty(trim((string) ($val['title'] ?? '')))) {
                continue;
            }
            $values[] = [
                'title' => trim($val['title']),
                'description' => trim($val['description'] ?? ''),
            ];
        }

        SiteContent::set('about', [
            'headline' => $validated['headline'],
            'intro' => $validated['intro'],
            'story' => $validated['story'],
            'vision' => $validated['vision'],
            'missions' => $missions,
            'values' => $values,
        ]);
    }

    private function updateContact(Request $request): void
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:300'],
            'google_maps_embed' => ['required', 'string', 'max:1000'],
            'google_maps_link' => ['required', 'string', 'max:500'],
        ]);

        $hours = [];
        foreach ($request->input('operating_hours', []) as $oh) {
            if (empty(trim((string) ($oh['day'] ?? '')))) {
                continue;
            }
            $hours[] = [
                'day' => trim($oh['day']),
                'hours' => trim($oh['hours'] ?? ''),
            ];
        }

        $socials = [];
        foreach ($request->input('socials', []) as $soc) {
            if (empty(trim((string) ($soc['name'] ?? ''))) || empty(trim((string) ($soc['url'] ?? '')))) {
                continue;
            }
            $socials[] = [
                'name' => trim($soc['name']),
                'handle' => trim($soc['handle'] ?? ''),
                'url' => trim($soc['url']),
            ];
        }

        SiteContent::set('contact', array_merge($validated, [
            'whatsapp' => preg_replace('/\D+/', '', $validated['whatsapp']),
            'operating_hours' => $hours,
            'socials' => $socials,
        ]));
    }

    private function storeUpload($file, string $folder): string
    {
        $dir = public_path("uploads/{$folder}");
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $filename = Str::random(16) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return "uploads/{$folder}/{$filename}";
    }
}
