<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VehicleAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.vehicles.index', [
            'vehicles' => Vehicle::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.vehicles.form', [
            'vehicle' => new Vehicle([
                'year' => (int) date('Y'),
                'capacity' => 5,
                'transmission' => 'Automatic',
                'fuel' => 'Bensin',
                'services' => ['lepas-kunci', 'dengan-sopir'],
                'featured' => false,
                'sort_order' => Vehicle::count() + 1,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVehicle($request);
        Vehicle::create($data);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Kendaraan "' . $data['name'] . '" berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('admin.vehicles.form', [
            'vehicle' => $vehicle,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $this->validateVehicle($request, $vehicle);
        $vehicle->update($data);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Kendaraan "' . $vehicle->name . '" berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $name = $vehicle->name;
        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Kendaraan "' . $name . '" berhasil dihapus.');
    }

    private function validateVehicle(Request $request, ?Vehicle $vehicle = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => [
                'nullable',
                'string',
                'max:140',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('vehicles', 'slug')->ignore($vehicle?->id),
            ],
            'brand' => ['required', 'string', 'max:60'],
            'type' => ['nullable', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:60'],
            'year' => ['required', 'integer', 'min:2000', 'max:' . ((int) date('Y') + 2)],
            'capacity' => ['required', 'integer', 'min:1', 'max:30'],
            'transmission' => ['required', 'string', 'max:40'],
            'fuel' => ['required', 'string', 'max:40'],
            'luggage' => ['nullable', 'string', 'max:80'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['in:lepas-kunci,dengan-sopir'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:3000'],
            'features_text' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'image_file' => [$vehicle ? 'nullable' : 'required_without_all:image_url,image', 'nullable', 'image', 'max:4096'],
            'gallery_text' => ['nullable', 'string'],
            'gallery_urls' => ['nullable', 'string'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'max:4096'],
            'existing_gallery' => ['nullable', 'array'],
            'existing_gallery.*' => ['string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'image_file.required_without_all' => 'Silakan upload foto utama dari lokal atau masukkan link gambar (URL).',
            'image_url.url' => 'Format link gambar utama tidak valid.',
        ]);

        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeUploadedImage($request->file('image_file'));
        } elseif (!empty(trim((string) ($validated['image_url'] ?? '')))) {
            $imagePath = $this->downloadImageToLocal(trim($validated['image_url']), 'image_url');
        } else {
            $imagePath = $validated['image'] ?? $vehicle?->image ?? 'images/hero/rc39-hero.jpg';
        }

        $features = array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', (string) ($validated['features_text'] ?? ''))
        )));

        $gallery = [];
        if ($request->boolean('gallery_managed')) {
            $gallery = array_values(array_filter(array_map(
                'trim',
                $validated['existing_gallery'] ?? []
            )));
        } elseif (!empty($validated['gallery_text'])) {
            $gallery = array_values(array_filter(array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', (string) $validated['gallery_text'])
            )));
        } elseif ($vehicle !== null) {
            $gallery = $vehicle->gallery ?? [];
        }

        foreach ($request->file('gallery_files', []) as $galleryFile) {
            if ($galleryFile instanceof UploadedFile) {
                $gallery[] = $this->storeUploadedImage($galleryFile);
            }
        }

        $galleryUrlLines = array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', (string) ($validated['gallery_urls'] ?? ''))
        )));
        foreach ($galleryUrlLines as $galleryUrl) {
            if (!filter_var($galleryUrl, FILTER_VALIDATE_URL)) {
                throw ValidationException::withMessages([
                    'gallery_urls' => 'Link foto galeri tidak valid: ' . $galleryUrl,
                ]);
            }
            $gallery[] = $this->downloadImageToLocal($galleryUrl, 'gallery_urls');
        }

        $gallery = array_values(array_unique($gallery));
        if (empty($gallery)) {
            $gallery = [$imagePath];
        } elseif (!in_array($imagePath, $gallery, true)) {
            array_unshift($gallery, $imagePath);
        }

        $slug = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['name']);
        if ($vehicle === null && Vehicle::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        return [
            'slug' => $slug,
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'type' => $validated['type'] ?? null,
            'category' => $validated['category'],
            'year' => (int) $validated['year'],
            'capacity' => (int) $validated['capacity'],
            'transmission' => $validated['transmission'],
            'fuel' => $validated['fuel'],
            'luggage' => $validated['luggage'] ?? null,
            'services' => $validated['services'],
            'featured' => $request->boolean('featured'),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'features' => $features,
            'image' => $imagePath,
            'gallery' => $gallery,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    private function ensureUploadDirectory(): string
    {
        $dir = public_path('uploads/vehicles');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }

    private function storeUploadedImage(UploadedFile $file): string
    {
        $dir = $this->ensureUploadDirectory();
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = Str::random(16) . '.' . $ext;
        $file->move($dir, $filename);

        return "uploads/vehicles/{$filename}";
    }

    private function downloadImageToLocal(string $url, string $errorField = 'image_url'): string
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw ValidationException::withMessages([
                $errorField => 'Link gambar harus menggunakan protokol http:// atau https://.',
            ]);
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['User-Agent' => 'RC39-CMS/1.0'])
                ->get($url);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                $errorField => 'Gagal mengunduh gambar dari link tersebut. Pastikan link dapat diakses.',
            ]);
        }

        if (!$response->successful()) {
            throw ValidationException::withMessages([
                $errorField => 'Gagal mengunduh gambar dari link (HTTP ' . $response->status() . ').',
            ]);
        }

        $contents = $response->body();
        if ($contents === '' || strlen($contents) > 5 * 1024 * 1024) {
            throw ValidationException::withMessages([
                $errorField => 'Ukuran gambar dari link tidak valid atau melebihi batas 5 MB.',
            ]);
        }

        $imageInfo = @getimagesizefromstring($contents);
        $mime = $imageInfo['mime'] ?? null;
        $extensionMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];

        if (!$mime || !isset($extensionMap[$mime])) {
            throw ValidationException::withMessages([
                $errorField => 'Link tidak mengarah ke file gambar yang didukung (JPG, PNG, WEBP, GIF).',
            ]);
        }

        $dir = $this->ensureUploadDirectory();
        $filename = Str::random(16) . '.' . $extensionMap[$mime];
        file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $contents);

        return "uploads/vehicles/{$filename}";
    }
}
