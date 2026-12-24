@extends('admin.layouts.app')

@section('title', ($isEdit ? 'Edit Kendaraan' : 'Tambah Kendaraan') . ' — CMS RC 39')
@section('heading', $isEdit ? 'Edit: ' . $vehicle->name : 'Tambah Kendaraan Baru')

@section('content')
    <form
        id="vehicle-form"
        method="POST"
        action="{{ $isEdit ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}"
        enctype="multipart/form-data"
        class="rounded-[24px] border border-[#E3E9F0] bg-white p-6 sm:p-8 space-y-6 dark:border-[#293B52] dark:bg-[#121E30]"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Nama Kendaraan *</label>
                <input type="text" name="name" value="{{ old('name', $vehicle->name) }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Slug URL (opsional, otomatis jika kosong)</label>
                <input type="text" name="slug" value="{{ old('slug', $vehicle->slug) }}" placeholder="toyota-avanza" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Merek *</label>
                <input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Tipe / Varian</label>
                <input type="text" name="type" value="{{ old('type', $vehicle->type) }}" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Kategori *</label>
                <select name="category" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                    @foreach (['City Car', 'MPV', 'SUV', 'Family Car', 'Premium'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $vehicle->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Tahun *</label>
                    <input type="number" name="year" value="{{ old('year', $vehicle->year) }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Kapasitas *</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $vehicle->capacity) }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Transmisi *</label>
                <input type="text" name="transmission" value="{{ old('transmission', $vehicle->transmission) }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Bahan Bakar *</label>
                <input type="text" name="fuel" value="{{ old('fuel', $vehicle->fuel) }}" required class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Kapasitas Bagasi</label>
                <input type="text" name="luggage" value="{{ old('luggage', $vehicle->luggage) }}" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $vehicle->sort_order) }}" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Layanan Tersedia *</label>
                @php $selectedServices = old('services', $vehicle->services ?? []); @endphp
                <div class="mt-2 flex gap-4 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="services[]" value="lepas-kunci" @checked(in_array('lepas-kunci', $selectedServices))>
                        <span>Lepas Kunci</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="services[]" value="dengan-sopir" @checked(in_array('dengan-sopir', $selectedServices))>
                        <span>Dengan Sopir</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center pt-5">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-[#0F1D32] dark:text-white">
                    <input type="checkbox" name="featured" value="1" @checked(old('featured', $vehicle->featured))>
                    <span>Tampilkan di Armada Unggulan (Homepage)</span>
                </label>
            </div>
        </div>

        <div
            x-data="{
                mode: '{{ old('image_url') ? 'link' : 'local' }}',
                previewUrl: '{{ $vehicle->image ? asset($vehicle->image) : '' }}',
                linkUrl: @js(old('image_url', '')),
                handleFileChange(event) {
                    const file = event.target.files?.[0];
                    if (file) {
                        this.previewUrl = URL.createObjectURL(file);
                    }
                },
                switchMode(nextMode) {
                    this.mode = nextMode;
                    if (nextMode === 'link' && this.linkUrl) {
                        this.previewUrl = this.linkUrl;
                    } else if (nextMode === 'local') {
                        const file = this.$refs.mainFileInput?.files?.[0];
                        this.previewUrl = file ? URL.createObjectURL(file) : '{{ $vehicle->image ? asset($vehicle->image) : '' }}';
                    }
                }
            }"
            class="grid grid-cols-1 gap-5 sm:grid-cols-2 rounded-2xl border border-[#E3E9F0] bg-[#F6F8FC]/60 p-4 sm:p-5 dark:border-[#293B52] dark:bg-[#080E1A]/50"
        >
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">
                    Foto Utama {{ $isEdit ? '(opsional jika tidak diubah)' : '*' }}
                </label>

                <div class="mt-2 inline-flex rounded-xl border border-[#E3E9F0] bg-white p-1 dark:border-[#293B52] dark:bg-[#121E30]">
                    <button
                        type="button"
                        @click="switchMode('local')"
                        :class="mode === 'local' ? 'bg-[#0B2A5B] text-white shadow-xs' : 'text-[#526071] hover:text-[#0F1D32] dark:text-[#A8B5C7] dark:hover:text-white'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                    >
                        <i data-lucide="upload" class="h-3.5 w-3.5"></i>
                        <span>Upload Lokal</span>
                    </button>
                    <button
                        type="button"
                        @click="switchMode('link')"
                        :class="mode === 'link' ? 'bg-[#0B2A5B] text-white shadow-xs' : 'text-[#526071] hover:text-[#0F1D32] dark:text-[#A8B5C7] dark:hover:text-white'"
                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors"
                    >
                        <i data-lucide="link" class="h-3.5 w-3.5"></i>
                        <span>Gunakan Link (URL)</span>
                    </button>
                </div>

                <div x-show="mode === 'local'" class="mt-3">
                    <input
                        x-ref="mainFileInput"
                        type="file"
                        name="image_file"
                        accept="image/*"
                        :disabled="mode !== 'local'"
                        @change="handleFileChange($event)"
                        class="block w-full rounded-xl border border-dashed border-[#CBD5E1] bg-white px-3 py-2.5 text-xs text-[#526071] file:mr-3 file:rounded-lg file:border-0 file:bg-[#0B2A5B]/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0B2A5B] hover:file:bg-[#0B2A5B]/20 dark:border-[#293B52] dark:bg-[#121E30] dark:text-[#A8B5C7] dark:file:bg-[#416BA8]/20 dark:file:text-[#A9C5EB]"
                    >
                    <p class="mt-1.5 text-[11px] text-[#526071] dark:text-[#A8B5C7]">
                        Pilih gambar dari perangkat Anda (JPG, PNG, WEBP, maks. 4 MB). Akan disimpan di penyimpanan lokal server.
                    </p>
                </div>

                <div x-show="mode === 'link'" x-cloak class="mt-3">
                    <input
                        type="url"
                        name="image_url"
                        x-model="linkUrl"
                        :disabled="mode !== 'link'"
                        @input="previewUrl = linkUrl"
                        placeholder="https://example.com/foto-kendaraan.jpg"
                        class="w-full rounded-xl border border-[#E3E9F0] bg-white px-4 py-2.5 text-xs dark:border-[#293B52] dark:bg-[#121E30] dark:text-white"
                    >
                    <p class="mt-1.5 text-[11px] text-[#526071] dark:text-[#A8B5C7]">
                        Tempel link gambar langsung. Gambar akan otomatis diunduh dan disimpan secara lokal di server.
                    </p>
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#0F1D32] dark:text-white">Preview Foto Utama</p>
                <div class="mt-2 flex h-32 w-52 items-center justify-center overflow-hidden rounded-xl border border-[#E3E9F0] bg-white dark:border-[#293B52] dark:bg-[#121E30]">
                    <template x-if="previewUrl">
                        <img :src="previewUrl" alt="Preview foto utama" class="h-full w-full object-cover">
                    </template>
                    <template x-if="!previewUrl">
                        <span class="text-xs text-[#526071] dark:text-[#A8B5C7]">Belum ada foto dipilih</span>
                    </template>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Deskripsi Singkat</label>
            <textarea name="short_description" rows="2" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('short_description', $vehicle->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Deskripsi Lengkap</label>
            <textarea name="description" rows="4" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('description', $vehicle->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Kelengkapan / Fitur (1 per baris)</label>
                <textarea name="features_text" rows="4" class="mt-1.5 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-4 py-2.5 text-sm dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white">{{ old('features_text', implode("\n", $vehicle->features ?? [])) }}</textarea>
            </div>
            <div
                x-data="{
                    existing: @js(array_values(old('existing_gallery', $vehicle->gallery ?? []))),
                    removeExisting(index) {
                        this.existing.splice(index, 1);
                    }
                }"
                class="space-y-3"
            >
                <input type="hidden" name="gallery_managed" value="1">
                <label class="block text-xs font-semibold text-[#0F1D32] dark:text-white">Foto Galeri (opsional)</label>

                <template x-if="existing.length > 0">
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="(img, idx) in existing" :key="idx">
                            <div class="group relative overflow-hidden rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] dark:border-[#293B52] dark:bg-[#080E1A]">
                                <input type="hidden" name="existing_gallery[]" :value="img">
                                <img :src="img.startsWith('http') ? img : '/' + img" alt="" class="h-16 w-full object-cover">
                                <button
                                    type="button"
                                    @click="removeExisting(idx)"
                                    title="Hapus foto ini"
                                    class="absolute top-1 right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[11px] font-bold text-white opacity-90 hover:bg-red-700"
                                >&times;</button>
                            </div>
                        </template>
                    </div>
                </template>

                <div>
                    <label class="block text-[11px] font-semibold text-[#526071] dark:text-[#A8B5C7]">Upload Foto Galeri (Lokal, bisa pilih lebih dari 1)</label>
                    <input
                        type="file"
                        name="gallery_files[]"
                        accept="image/*"
                        multiple
                        class="mt-1 block w-full rounded-xl border border-dashed border-[#CBD5E1] bg-[#F6F8FC] px-3 py-2 text-xs text-[#526071] file:mr-3 file:rounded-lg file:border-0 file:bg-[#0B2A5B]/10 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-[#0B2A5B] dark:border-[#293B52] dark:bg-[#080E1A] dark:text-[#A8B5C7] dark:file:bg-[#416BA8]/20 dark:file:text-[#A9C5EB]"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-[#526071] dark:text-[#A8B5C7]">Atau Tambah Link Foto Galeri (1 URL per baris)</label>
                    <textarea
                        name="gallery_urls"
                        rows="2"
                        placeholder="https://example.com/interior.jpg&#10;https://example.com/bagasi.jpg"
                        class="mt-1 w-full rounded-xl border border-[#E3E9F0] bg-[#F6F8FC] px-3 py-2 text-xs dark:border-[#293B52] dark:bg-[#080E1A] dark:text-white"
                    >{{ old('gallery_urls') }}</textarea>
                    <p class="mt-1 text-[11px] text-[#526071] dark:text-[#A8B5C7]">Semua foto galeri (upload maupun link) otomatis disimpan secara lokal.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-[#0B2A5B] px-7 py-3 text-sm font-semibold text-white shadow-md hover:bg-[#153D78]">
                <i data-lucide="save" class="h-4 w-4"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kendaraan' }}</span>
            </button>
            <a href="{{ route('admin.vehicles.index') }}" class="rounded-full border border-[#E3E9F0] px-6 py-3 text-sm font-semibold dark:border-[#293B52]">
                Batal
            </a>
        </div>
    </form>

    <script>
        (function () {
            const form = document.getElementById('vehicle-form');
            if (!form || typeof DataTransfer === 'undefined') return;

            const MAX_BYTES = 1200 * 1024;
            const MAX_DIM = 1920;

            function compressImage(file) {
                if (!file.type.startsWith('image/') || file.size <= MAX_BYTES) {
                    return Promise.resolve(file);
                }

                return new Promise((resolve) => {
                    const img = new Image();
                    const url = URL.createObjectURL(file);
                    img.onload = () => {
                        URL.revokeObjectURL(url);
                        let { width, height } = img;
                        if (width > MAX_DIM || height > MAX_DIM) {
                            const ratio = Math.min(MAX_DIM / width, MAX_DIM / height);
                            width = Math.round(width * ratio);
                            height = Math.round(height * ratio);
                        }
                        const canvas = document.createElement('canvas');
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) return resolve(file);
                        ctx.drawImage(img, 0, 0, width, height);
                        canvas.toBlob((blob) => {
                            if (!blob || blob.size >= file.size) return resolve(file);
                            const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                            resolve(new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() }));
                        }, 'image/jpeg', 0.85);
                    };
                    img.onerror = () => {
                        URL.revokeObjectURL(url);
                        resolve(file);
                    };
                    img.src = url;
                });
            }

            let submitting = false;
            form.addEventListener('submit', async (e) => {
                if (submitting) return;
                const fileInputs = Array.from(form.querySelectorAll('input[type="file"]:not(:disabled)'));
                const hasLargeFile = fileInputs.some((input) =>
                    Array.from(input.files || []).some((f) => f.type.startsWith('image/') && f.size > MAX_BYTES)
                );
                if (!hasLargeFile) return;

                e.preventDefault();
                submitting = true;
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-70', 'cursor-wait');
                }

                try {
                    for (const input of fileInputs) {
                        const files = Array.from(input.files || []);
                        if (!files.length) continue;
                        const dt = new DataTransfer();
                        for (const f of files) {
                            dt.items.add(await compressImage(f));
                        }
                        input.files = dt.files;
                    }
                } finally {
                    form.submit();
                }
            });
        })();
    </script>
@endsection
