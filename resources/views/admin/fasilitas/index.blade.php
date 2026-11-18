@extends('layouts.app')

@section('title', 'Fasilitas Kota')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Fasilitas Kota</h1>
        <a href="{{ route('admin.fasilitas.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">+ Tambah Fasilitas</a>
    </div>

    <form method="GET" action="{{ route('admin.fasilitas.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama fasilitas..."
               class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">

        <select name="kecamatan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">Semua kecamatan</option>
            @foreach ($daftarKecamatan as $kecamatan)
                <option value="{{ $kecamatan->id_wilayah }}" @selected($idKecamatan === (string) $kecamatan->id_wilayah)>{{ $kecamatan->nama_wilayah }}</option>
            @endforeach
        </select>

        <select name="jenis" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">Semua jenis</option>
            @foreach ($daftarJenis as $namaJenis)
                <option value="{{ $namaJenis }}" @selected($jenis === $namaJenis)>{{ $namaJenis }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '' || $idKecamatan !== '' || $jenis !== '')
            <a href="{{ route('admin.fasilitas.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Fasilitas</th>
                    <th class="p-3">Jenis</th>
                    <th class="p-3">Kelurahan</th>
                    <th class="p-3">Kecamatan</th>
                    <th class="p-3">Alamat</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarFasilitas as $fasilitas)
                    <tr>
                        <td class="p-3">{{ $daftarFasilitas->firstItem() + $loop->index }}</td>
                        <td class="p-3 font-medium">{{ $fasilitas->nama_fasilitas }}</td>
                        <td class="p-3">{{ $fasilitas->jenis }}</td>
                        <td class="p-3">{{ $fasilitas->wilayah?->nama_wilayah ?? '-' }}</td>
                        <td class="p-3">{{ $fasilitas->wilayah?->induk?->nama_wilayah ?? '-' }}</td>
                        <td class="p-3 text-gray-600">{{ $fasilitas->alamat }}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.fasilitas.edit', $fasilitas) }}" class="text-brand-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.fasilitas.destroy', $fasilitas) }}"
                                      onsubmit="return confirm('Hapus fasilitas &quot;{{ addslashes($fasilitas->nama_fasilitas) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">Belum ada fasilitas kota.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarFasilitas->links() }}</div>
@endsection
