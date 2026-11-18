@extends('layouts.app')

@section('title', 'Wilayah')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Wilayah</h1>
        <a href="{{ route('admin.wilayah.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">+ Tambah Kecamatan</a>
    </div>

    <form method="GET" action="{{ route('admin.wilayah.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari kecamatan atau kelurahan..."
               class="w-full max-w-sm rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('admin.wilayah.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="space-y-3">
        @forelse ($daftarKecamatan as $kecamatan)
            <details class="rounded-lg border border-gray-200 bg-white" @if ($cari !== '') open @endif>
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 p-4">
                    <span>
                        <span class="font-semibold text-gray-900">{{ $kecamatan->nama_wilayah }}</span>
                        <span class="ml-2 rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-600">{{ $kecamatan->kelurahan_count }} kelurahan</span>
                    </span>
                    <span class="flex items-center gap-3 text-sm">
                        <a href="{{ route('admin.wilayah.create', ['induk' => $kecamatan->id_wilayah]) }}" class="text-brand-700 hover:underline">Tambah Kelurahan</a>
                        <a href="{{ route('admin.wilayah.edit', $kecamatan) }}" class="text-brand-700 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.wilayah.destroy', $kecamatan) }}"
                              onsubmit="return confirm('Hapus kecamatan &quot;{{ addslashes($kecamatan->nama_wilayah) }}&quot;?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </span>
                </summary>

                <ul class="divide-y divide-gray-100 border-t border-gray-100">
                    @forelse ($kecamatan->kelurahan as $kelurahan)
                        <li class="flex items-center justify-between gap-3 px-6 py-3 text-sm">
                            <span>{{ $kelurahan->nama_wilayah }}</span>
                            <span class="flex items-center gap-3">
                                <a href="{{ route('admin.wilayah.edit', $kelurahan) }}" class="text-brand-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.wilayah.destroy', $kelurahan) }}"
                                      onsubmit="return confirm('Hapus kelurahan &quot;{{ addslashes($kelurahan->nama_wilayah) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </span>
                        </li>
                    @empty
                        <li class="px-6 py-3 text-sm text-gray-500">Belum ada kelurahan.</li>
                    @endforelse
                </ul>
            </details>
        @empty
            <div class="rounded-lg border border-gray-200 bg-white p-6 text-center text-gray-500">Belum ada data wilayah.</div>
        @endforelse
    </div>
@endsection
