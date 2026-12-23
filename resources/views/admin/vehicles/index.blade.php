@extends('admin.layouts.app')

@section('title', 'Kelola Armada — CMS RC 39')
@section('heading', 'Kelola Armada Kendaraan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-[#526071] dark:text-[#A8B5C7]">
            Tambah, ubah, atau hapus kendaraan yang tampil di katalog publik.
        </p>
        <a href="{{ route('admin.vehicles.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#0B2A5B] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-[#153D78]">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Tambah Kendaraan</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-[24px] border border-[#E3E9F0] bg-white shadow-xs dark:border-[#293B52] dark:bg-[#121E30]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#E3E9F0] bg-[#F6F8FC] text-xs uppercase tracking-wider text-[#526071] dark:border-[#293B52] dark:bg-[#080E1A] dark:text-[#A8B5C7]">
                    <tr>
                        <th class="px-5 py-3.5">Kendaraan</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Spesifikasi</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E9F0] dark:divide-[#293B52]">
                    @forelse ($vehicles as $vehicle)
                        <tr class="hover:bg-[#F6F8FC]/60 dark:hover:bg-[#1A2A40]/40">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ asset($vehicle->image) }}" alt="{{ $vehicle->name }}" class="h-12 w-18 rounded-xl object-cover bg-[#EEF2F7]">
                                    <div>
                                        <p class="font-display font-bold text-[#0F1D32] dark:text-white">{{ $vehicle->name }}</p>
                                        <p class="text-xs text-[#526071] dark:text-[#A8B5C7]">{{ $vehicle->brand }} &bull; {{ $vehicle->year }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-[#EEF2F7] px-3 py-1 text-xs font-semibold text-[#0B2A5B] dark:bg-[#1A2A40] dark:text-[#A9C5EB]">
                                    {{ $vehicle->category }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                {{ $vehicle->capacity }} Kursi &bull; {{ $vehicle->transmission }} &bull; {{ $vehicle->fuel }}
                            </td>
                            <td class="px-5 py-4">
                                @if ($vehicle->featured)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#16A36A]/10 px-2.5 py-1 text-xs font-semibold text-[#16A36A]">
                                        <i data-lucide="star" class="h-3 w-3"></i>
                                        Unggulan
                                    </span>
                                @else
                                    <span class="text-xs text-[#526071] dark:text-[#A8B5C7]">Reguler</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="inline-flex items-center gap-1.5 rounded-full border border-[#E3E9F0] px-3.5 py-1.5 text-xs font-semibold text-[#0F1D32] hover:bg-[#EEF2F7] dark:border-[#293B52] dark:text-white dark:hover:bg-[#1A2A40]">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                    <span>Edit</span>
                                </a>
                                <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" class="inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-red-200 px-3.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 dark:border-red-900/50 dark:text-red-400">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm">Belum ada kendaraan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
