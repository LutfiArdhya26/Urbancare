@extends('layouts.app')

@section('title', 'Unit Penanganan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Unit Penanganan</h1>
        <a href="{{ route('admin.unit.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">+ Tambah Unit</a>
    </div>

    <form method="GET" action="{{ route('admin.unit.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama unit..."
               class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">

        <select name="kategori" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">— Semua kategori —</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->id_kategori }}" @selected($idKategori === (string) $kategori->id_kategori)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '' || $idKategori !== '')
            <a href="{{ route('admin.unit.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Unit</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Kontak</th>
                    <th class="p-3">Keterangan</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarUnit as $unit)
                    <tr>
                        <td class="p-3">{{ $daftarUnit->firstItem() + $loop->index }}</td>
                        <td class="p-3 font-medium">{{ $unit->nama_unit }}</td>
                        <td class="p-3">{{ $unit->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="p-3">{{ $unit->kontak ?: '-' }}</td>
                        <td class="p-3 text-gray-600">{{ \Illuminate\Support\Str::limit($unit->keterangan, 80) ?: '-' }}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.unit.edit', $unit) }}" class="text-brand-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.unit.destroy', $unit) }}"
                                      onsubmit="return confirm('Hapus unit &quot;{{ addslashes($unit->nama_unit) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">Belum ada unit penanganan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarUnit->links() }}</div>
@endsection
