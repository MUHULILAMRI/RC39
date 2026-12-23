@extends('admin.layouts.app')

@section('title', 'Edit ' . $sectionTitle . ' — CMS RC 39')
@section('heading', 'Edit Halaman: ' . $sectionTitle)

@section('content')
    <!-- Quick Page Section Tabs -->
    <div class="flex flex-wrap gap-2">
        @foreach ([
            'home' => ['Brand & Hero', 'home'],
            'services' => ['Layanan', 'layers'],
            'why-us' => ['Keunggulan', 'award'],
            'gallery' => ['Galeri Foto', 'image'],
            'testimonials' => ['Testimoni', 'message-square-quote'],
            'faq' => ['FAQ', 'help-circle'],
            'about' => ['Tentang Kami', 'building-2'],
            'contact' => ['Kontak & Maps', 'map-pin'],
        ] as $slug => [$label, $icon])
            <a
                href="{{ route('admin.pages.edit', $slug) }}"
                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition-all {{ $section === $slug
                    ? 'bg-[#0B2A5B] text-white shadow-sm dark:bg-white dark:text-[#0B2A5B]'
                    : 'border border-[#E3E9F0] bg-white text-[#526071] hover:text-[#0F1D32] dark:border-[#293B52] dark:bg-[#121E30] dark:text-[#A8B5C7] dark:hover:text-white' }}"
            >
                <i data-lucide="{{ $icon }}" class="h-3.5 w-3.5"></i>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $section) }}" enctype="multipart/form-data" class="space-y-6 rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 dark:border-[#293B52] dark:bg-[#121E30]">
        @csrf
        @method('PUT')

        @if ($section === 'home')
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Nama Brand</label>
                    <input type="text" name="name" value="{{ old('name', $data['name'] ?? '') }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Nama Singkat</label>
                    <input type="text" name="short_name" value="{{ old('short_name', $data['short_name'] ?? '') }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $data['tagline'] ?? '') }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Deskripsi Brand (SEO &amp; Footer)</label>
                <textarea name="description" rows="2" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('description', $data['description'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Headline Hero</label>
                <input type="text" name="hero_headline" value="{{ old('hero_headline', $data['hero_headline'] ?? '') }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Deskripsi Hero</label>
                <textarea name="hero_description" rows="3" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('hero_description', $data['hero_description'] ?? '') }}</textarea>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 items-center">
                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Upload Foto Hero Baru</label>
                    <input type="file" name="hero_image_file" accept="image/*" class="mt-1.5 block w-full text-xs">
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white mt-3">Path Foto Hero</label>
                    <input type="text" name="hero_image" value="{{ old('hero_image', $data['hero_image'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
                @if (!empty($data['hero_image']))
                    <img src="{{ asset($data['hero_image']) }}" alt="Hero" class="h-32 w-56 rounded-xl object-cover">
                @endif
            </div>

        @elseif ($section === 'services')
            @foreach ($data as $i => $svc)
                <div class="rounded-2xl border border-[#E3E9F0] p-5 space-y-3 dark:border-[#293B52]">
                    <input type="hidden" name="services[{{ $i }}][slug]" value="{{ $svc['slug'] ?? '' }}">
                    <input type="hidden" name="services[{{ $i }}][icon]" value="{{ $svc['icon'] ?? 'car' }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold">Judul Layanan</label>
                            <input type="text" name="services[{{ $i }}][title]" value="{{ $svc['title'] ?? '' }}" class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Label Singkat</label>
                            <input type="text" name="services[{{ $i }}][short_label]" value="{{ $svc['short_label'] ?? '' }}" class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Deskripsi</label>
                        <textarea name="services[{{ $i }}][description]" rows="2" class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ $svc['description'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Poin Keunggulan (1 per baris)</label>
                        <textarea name="services[{{ $i }}][highlights_text]" rows="3" class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ implode("\n", $svc['highlights'] ?? []) }}</textarea>
                    </div>
                </div>
            @endforeach

        @elseif ($section === 'why-us')
            @foreach ($data as $i => $item)
                <div class="rounded-2xl border border-[#E3E9F0] p-4 space-y-3 dark:border-[#293B52]">
                    <input type="hidden" name="items[{{ $i }}][icon]" value="{{ $item['icon'] ?? 'shield-check' }}">
                    <div>
                        <label class="block text-xs font-semibold">Judul Keunggulan {{ $i + 1 }}</label>
                        <input type="text" name="items[{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Deskripsi</label>
                        <textarea name="items[{{ $i }}][description]" rows="2" class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ $item['description'] ?? '' }}</textarea>
                    </div>
                </div>
            @endforeach

        @elseif ($section === 'gallery')
            <div x-data="{ count: {{ count($data) }} }" class="space-y-4">
                @foreach ($data as $i => $item)
                    <div class="rounded-2xl border border-[#E3E9F0] p-4 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center dark:border-[#293B52]">
                        <img src="{{ asset($item['image']) }}" alt="" class="sm:col-span-3 h-24 w-full rounded-xl object-cover">
                        <div class="sm:col-span-9 space-y-2">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="gallery[{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" placeholder="Judul" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                                <input type="text" name="gallery[{{ $i }}][category]" value="{{ $item['category'] ?? '' }}" placeholder="Kategori" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <input type="text" name="gallery[{{ $i }}][image]" value="{{ $item['image'] ?? '' }}" class="flex-1 rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-1.5 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                                <input type="file" name="gallery_files[{{ $i }}]" accept="image/*" class="text-xs">
                                <label class="text-xs text-red-600 font-semibold"><input type="checkbox" name="gallery[{{ $i }}][_delete]" value="1"> Hapus</label>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="rounded-2xl border border-dashed border-[#0B2A5B]/30 p-4 space-y-2">
                    <p class="text-xs font-bold text-[#0B2A5B] dark:text-[#A9C5EB]">+ Tambah Foto Galeri Baru</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="gallery[new][title]" placeholder="Judul foto baru" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                        <input type="text" name="gallery[new][category]" placeholder="Kategori (mis. Armada)" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    </div>
                    <input type="file" name="gallery_files[new]" accept="image/*" class="text-xs">
                </div>
            </div>

        @elseif ($section === 'testimonials')
            <div class="space-y-4">
                @foreach ($data as $i => $item)
                    <div class="rounded-2xl border border-[#E3E9F0] p-4 space-y-2 dark:border-[#293B52]">
                        <div class="flex justify-between gap-3">
                            <input type="text" name="testimonials[{{ $i }}][name]" value="{{ $item['name'] ?? '' }}" placeholder="Nama Pelanggan" class="flex-1 rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            <input type="number" min="1" max="5" name="testimonials[{{ $i }}][rating]" value="{{ $item['rating'] ?? 5 }}" class="w-20 rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            <label class="text-xs text-red-600 font-semibold self-center"><input type="checkbox" name="testimonials[{{ $i }}][_delete]" value="1"> Hapus</label>
                        </div>
                        <textarea name="testimonials[{{ $i }}][review]" rows="2" class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ $item['review'] ?? '' }}</textarea>
                    </div>
                @endforeach

                <div class="rounded-2xl border border-dashed border-[#0B2A5B]/30 p-4 space-y-2">
                    <p class="text-xs font-bold text-[#0B2A5B] dark:text-[#A9C5EB]">+ Tambah Testimoni Pelanggan Nyata</p>
                    <div class="flex gap-3">
                        <input type="text" name="testimonials[new][name]" placeholder="Nama pelanggan" class="flex-1 rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                        <input type="number" min="1" max="5" name="testimonials[new][rating]" placeholder="5" class="w-20 rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    </div>
                    <textarea name="testimonials[new][review]" rows="2" placeholder="Ulasan pelanggan..." class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white"></textarea>
                </div>
            </div>

        @elseif ($section === 'faq')
            <div class="space-y-4">
                @foreach ($data as $i => $item)
                    <div class="rounded-2xl border border-[#E3E9F0] p-4 space-y-2 dark:border-[#293B52]">
                        <div class="flex justify-between gap-3">
                            <input type="text" name="faq[{{ $i }}][question]" value="{{ $item['question'] ?? '' }}" class="flex-1 rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm font-semibold dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            <label class="text-xs text-red-600 font-semibold self-center"><input type="checkbox" name="faq[{{ $i }}][_delete]" value="1"> Hapus</label>
                        </div>
                        <textarea name="faq[{{ $i }}][answer]" rows="2" class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ $item['answer'] ?? '' }}</textarea>
                    </div>
                @endforeach

                <div class="rounded-2xl border border-dashed border-[#0B2A5B]/30 p-4 space-y-2">
                    <p class="text-xs font-bold text-[#0B2A5B] dark:text-[#A9C5EB]">+ Tambah Pertanyaan FAQ Baru</p>
                    <input type="text" name="faq[new][question]" placeholder="Pertanyaan baru..." class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    <textarea name="faq[new][answer]" rows="2" placeholder="Jawaban..." class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white"></textarea>
                </div>
            </div>

        @elseif ($section === 'about')
            <div>
                <label class="block text-xs font-semibold">Headline Tentang Kami</label>
                <input type="text" name="headline" value="{{ old('headline', $data['headline'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold">Pengantar (Intro)</label>
                <textarea name="intro" rows="2" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('intro', $data['intro'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold">Sejarah Singkat</label>
                <textarea name="story" rows="3" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('story', $data['story'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold">Visi</label>
                <textarea name="vision" rows="2" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('vision', $data['vision'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold">Misi (1 poin per baris)</label>
                <textarea name="missions_text" rows="4" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('missions_text', implode("\n", $data['missions'] ?? [])) }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach (($data['values'] ?? []) as $i => $val)
                    <div class="rounded-2xl border border-[#E3E9F0] p-4 space-y-2 dark:border-[#293B52]">
                        <input type="text" name="values[{{ $i }}][title]" value="{{ $val['title'] ?? '' }}" class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-sm font-semibold dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                        <textarea name="values[{{ $i }}][description]" rows="2" class="w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ $val['description'] ?? '' }}</textarea>
                    </div>
                @endforeach
            </div>

        @elseif ($section === 'contact')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold">Nama Perusahaan</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $data['company_name'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Nomor WhatsApp (format 628xxx)</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $data['whatsapp'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $data['phone'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email', $data['email'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold">Alamat Lengkap</label>
                <input type="text" name="address" value="{{ old('address', $data['address'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold">Google Maps Embed URL</label>
                <input type="text" name="google_maps_embed" value="{{ old('google_maps_embed', $data['google_maps_embed'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold">Google Maps Direct Link</label>
                <input type="text" name="google_maps_link" value="{{ old('google_maps_link', $data['google_maps_link'] ?? '') }}" required class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <p class="text-xs font-semibold">Jam Operasional</p>
                    @foreach (($data['operating_hours'] ?? []) as $i => $oh)
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="operating_hours[{{ $i }}][day]" value="{{ $oh['day'] ?? '' }}" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            <input type="text" name="operating_hours[{{ $i }}][hours]" value="{{ $oh['hours'] ?? '' }}" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                        </div>
                    @endforeach
                </div>
                <div class="space-y-2">
                    <p class="text-xs font-semibold">Media Sosial</p>
                    @foreach (($data['socials'] ?? []) as $i => $soc)
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="socials[{{ $i }}][name]" value="{{ $soc['name'] ?? '' }}" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                            <input type="text" name="socials[{{ $i }}][url]" value="{{ $soc['url'] ?? '' }}" class="rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="pt-2">
            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-[#0B2A5B] px-7 py-3 text-sm font-semibold text-white shadow-md hover:bg-[#153D78]">
                <i data-lucide="save" class="h-4 w-4"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
@endsection
