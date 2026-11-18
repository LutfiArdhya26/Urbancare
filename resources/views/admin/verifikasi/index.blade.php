@extends('layouts.app')

@section('title', 'Verifikasi Laporan')

@section('content')
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-900">Verifikasi Laporan</h1>
        <p class="text-sm text-gray-600">Laporan yang menunggu verifikasi, yang paling lama menunggu di atas.</p>
    </div>

    <form method="GET" action="{{ route('admin.verifikasi.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul atau nomor tiket..."
               class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">

        <select name="kategori" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">Semua kategori</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->id_kategori }}" @selected($idKategori === (string) $kategori->id_kategori)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>

        <select name="kecamatan" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">Semua kecamatan</option>
            @foreach ($daftarKecamatan as $kecamatan)
                <option value="{{ $kecamatan->id_wilayah }}" @selected($idKecamatan === (string) $kecamatan->id_wilayah)>{{ $kecamatan->nama_wilayah }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '' || $idKategori !== '' || $idKecamatan !== '')
            <a href="{{ route('admin.verifikasi.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No. Tiket</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Kelurahan</th>
                    <th class="p-3">Pelapor</th>
                    <th class="p-3">Dikirim</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarLaporan as $laporan)
                    <tr>
                        <td class="p-3 font-mono text-xs">{{ $laporan->nomor_tiket }}</td>
                        <td class="p-3 font-medium">{{ $laporan->judul }}</td>
                        <td class="p-3">{{ $laporan->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="p-3">{{ $laporan->wilayah?->nama_wilayah ?? '-' }}</td>
                        <td class="p-3">{{ $laporan->pelapor?->name ?? '-' }}</td>
                        <td class="p-3 text-gray-600">{{ $laporan->created_at?->diffForHumans() }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('admin.verifikasi.show', $laporan) }}" class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-700">Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">Tidak ada laporan yang menunggu verifikasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarLaporan->links() }}</div>
@endsection
