@extends('layouts.app')

@section('title', 'Kategori Masalah')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Kategori Masalah</h1>
        <a href="{{ route('admin.kategori.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">+ Tambah Kategori</a>
    </div>

    <form method="GET" action="{{ route('admin.kategori.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama kategori..."
               class="w-full max-w-sm rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('admin.kategori.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Kategori</th>
                    <th class="p-3">Deskripsi</th>
                    {{-- TODO: kolom "Jumlah Laporan" ditambahkan setelah model Laporan ada di main. --}}
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarKategori as $kategori)
                    <tr>
                        <td class="p-3">{{ $daftarKategori->firstItem() + $loop->index }}</td>
                        <td class="p-3 font-medium">{{ $kategori->nama_kategori }}</td>
                        <td class="p-3 text-gray-600">{{ \Illuminate\Support\Str::limit($kategori->deskripsi, 80) ?: '-' }}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="text-brand-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}"
                                      onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($kategori->nama_kategori) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">Belum ada kategori masalah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarKategori->links() }}</div>
@endsection
