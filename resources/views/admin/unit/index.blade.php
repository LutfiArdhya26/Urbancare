@extends('layouts.app')

@section('title', 'Unit Penanganan')

@section('content')
    <x-alert-notifikasi />

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Unit Penanganan</h1>
            <p class="mt-0.5 text-sm text-gray-600">Kelola instansi atau tim teknis yang menangani laporan fasilitas kota.</p>
        </div>
        <a href="{{ route('admin.unit.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-brand-700">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
            </svg>
            Tambah Unit
        </a>
    </div>

    <form method="GET" action="{{ route('admin.unit.index') }}" class="mb-4 flex flex-wrap items-center gap-2 rounded-xl border border-gray-200 bg-white p-3.5 shadow-xs">
        <div class="relative w-full sm:max-w-xs">
            <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
            </svg>
            <input type="text" name="cari" value="{{ $cari }}" aria-label="Cari nama unit atau kontak"
                   placeholder="Cari nama unit atau kontak..."
                   class="w-full rounded-lg border border-gray-300 py-2 pr-3 pl-9 text-sm focus:border-brand-600 focus:outline-none">
        </div>

        <select name="kategori" aria-label="Filter kategori"
                class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">— Semua kategori —</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->id_kategori }}" @selected($idKategori === (string) $kategori->id_kategori)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>

        <button type="submit" class="cursor-pointer rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-gray-900">Cari</button>
        @if ($cari !== '' || $idKategori !== '')
            <a href="{{ route('admin.unit.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-xs">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold tracking-wide text-gray-600 uppercase">
                <tr>
                    <th class="p-3.5">No</th>
                    <th class="p-3.5">Nama Unit</th>
                    <th class="p-3.5">Kategori</th>
                    <th class="p-3.5">Kontak</th>
                    <th class="p-3.5">Keterangan</th>
                    <th class="p-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarUnit as $unit)
                    <tr class="transition-colors hover:bg-gray-50/70">
                        <td class="p-3.5 text-gray-500">{{ $daftarUnit->firstItem() + $loop->index }}</td>
                        <td class="p-3.5 font-medium text-gray-900">{{ $unit->nama_unit }}</td>
                        <td class="p-3.5">
                            @if ($unit->kategori)
                                <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700">
                                    {{ $unit->kategori->nama_kategori }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-gray-700">{{ $unit->kontak ?: '-' }}</td>
                        <td class="p-3.5 text-gray-600">{{ \Illuminate\Support\Str::limit($unit->keterangan, 80) ?: '-' }}</td>
                        <td class="p-3.5">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.unit.edit', $unit) }}"
                                   class="rounded-md px-2.5 py-1.5 text-xs font-medium text-brand-700 transition-colors hover:bg-brand-50">
                                    Ubah
                                </a>
                                <button type="button"
                                        data-modal-hapus="modal-hapus-unit"
                                        data-hapus-url="{{ route('admin.unit.destroy', $unit) }}"
                                        data-hapus-nama="{{ $unit->nama_unit }}"
                                        class="cursor-pointer rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 transition-colors hover:bg-red-50 hover:text-red-700">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500">
                            @if ($cari !== '' || $idKategori !== '')
                                Tidak ada unit penanganan yang cocok dengan pencarian Anda.
                            @else
                                Belum ada unit penanganan.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarUnit->links() }}</div>

    <x-modal-hapus id="modal-hapus-unit" judul="Hapus Unit Penanganan" />
@endsection
