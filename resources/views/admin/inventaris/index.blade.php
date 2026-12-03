@extends('layouts.app')

@section('title', 'Inventaris Material')

@section('content')
    <x-alert-notifikasi />

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Inventaris Material</h1>
            <p class="mt-0.5 text-sm text-gray-600">Pantau ketersediaan stok material perbaikan fasilitas kota.</p>
        </div>
        <a href="{{ route('admin.inventaris.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-brand-700">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
            </svg>
            Tambah Material
        </a>
    </div>

    @php($statusAktif = $statusStok ?? '')

    <form method="GET" action="{{ route('admin.inventaris.index') }}" class="mb-4 flex flex-wrap items-center gap-2 rounded-xl border border-gray-200 bg-white p-3.5 shadow-xs">
        <div class="relative w-full sm:max-w-xs">
            <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
            </svg>
            <input type="text" name="cari" value="{{ $cari }}" aria-label="Cari nama material atau satuan"
                   placeholder="Cari nama material atau satuan..."
                   class="w-full rounded-lg border border-gray-300 py-2 pr-3 pl-9 text-sm focus:border-brand-600 focus:outline-none">
        </div>

        <select name="status" aria-label="Filter status stok"
                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">— Semua status stok —</option>
            <option value="tersedia" @selected($statusAktif === 'tersedia')>Tersedia (&gt; {{ \App\Models\InventarisMaterial::BATAS_STOK_MENIPIS }})</option>
            <option value="menipis" @selected($statusAktif === 'menipis')>Menipis (1–{{ \App\Models\InventarisMaterial::BATAS_STOK_MENIPIS }})</option>
            <option value="habis" @selected($statusAktif === 'habis')>Habis (0)</option>
        </select>

        <button type="submit" class="cursor-pointer rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-gray-900">Cari</button>
        @if ($cari !== '' || $statusAktif !== '' || ($hanyaMenipis ?? false))
            <a href="{{ route('admin.inventaris.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-xs">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold tracking-wide text-gray-600 uppercase">
                <tr>
                    <th class="p-3.5">No</th>
                    <th class="p-3.5">Nama Material</th>
                    <th class="p-3.5">Satuan</th>
                    <th class="p-3.5">Stok</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5">Keterangan</th>
                    <th class="p-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarMaterial as $material)
                    @php($status = $material->statusStok())
                    <tr class="transition-colors hover:bg-gray-50/70">
                        <td class="p-3.5 text-gray-500">{{ $daftarMaterial->firstItem() + $loop->index }}</td>
                        <td class="p-3.5 font-medium text-gray-900">{{ $material->nama_material }}</td>
                        <td class="p-3.5 text-gray-700">{{ $material->satuan }}</td>
                        <td class="p-3.5 font-semibold text-gray-900">{{ $material->stok }}</td>
                        <td class="p-3.5">
                            @if ($status === 'habis')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-600" aria-hidden="true"></span>
                                    Habis
                                </span>
                            @elseif ($status === 'menipis')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
                                    Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                    Tersedia
                                </span>
                            @endif
                        </td>
                        <td class="p-3.5 text-gray-600">{{ \Illuminate\Support\Str::limit($material->keterangan, 80) ?: '-' }}</td>
                        <td class="p-3.5">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.inventaris.edit', $material) }}"
                                   class="rounded-md px-2.5 py-1.5 text-xs font-medium text-brand-700 transition-colors hover:bg-brand-50">
                                    Ubah
                                </a>
                                <button type="button"
                                        data-modal-hapus="modal-hapus-material"
                                        data-hapus-url="{{ route('admin.inventaris.destroy', $material) }}"
                                        data-hapus-nama="{{ $material->nama_material }}"
                                        class="cursor-pointer rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 transition-colors hover:bg-red-50 hover:text-red-700">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            @if ($cari !== '' || $statusAktif !== '' || ($hanyaMenipis ?? false))
                                Tidak ada material yang cocok dengan filter pencarian Anda.
                            @else
                                Belum ada material inventaris.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarMaterial->links() }}</div>

    <x-modal-hapus id="modal-hapus-material" judul="Hapus Material Inventaris" />
@endsection
