@extends('layouts.app')

@section('title', 'Aspirasi & Saran Warga')

@section('content')
    @php($sedangDisaring = $cari !== '' || $status !== '')

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Aspirasi &amp; Saran Warga</h1>
        <p class="mt-0.5 text-sm text-gray-600">Tinjau, tanggapi, dan kelola aspirasi serta saran yang disampaikan warga.</p>
    </div>

    {{-- Ringkasan jumlah aspirasi per status --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs font-medium text-gray-500">Total Aspirasi</div>
            <div class="mt-2 text-2xl font-bold text-gray-900">{{ $ringkasanStatus['total'] }}</div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs font-medium text-gray-500">Baru</div>
            <div class="mt-2 text-2xl font-bold text-gray-700">{{ $ringkasanStatus['baru'] }}</div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs font-medium text-gray-500">Ditinjau</div>
            <div class="mt-2 text-2xl font-bold text-blue-700">{{ $ringkasanStatus['ditinjau'] }}</div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs font-medium text-gray-500">Ditindaklanjuti</div>
            <div class="mt-2 text-2xl font-bold text-amber-700">{{ $ringkasanStatus['ditindaklanjuti'] }}</div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs font-medium text-gray-500">Selesai</div>
            <div class="mt-2 text-2xl font-bold text-emerald-700">{{ $ringkasanStatus['selesai'] }}</div>
        </div>
    </div>

    {{-- Form pencarian & filter status --}}
    <form method="GET" action="{{ route('admin.aspirasi.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <input
            type="text"
            name="cari"
            value="{{ $cari }}"
            placeholder="Cari judul, isi, atau nama warga..."
            class="w-full max-w-sm rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"
        >

        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">Semua status</option>
            @foreach ($daftarStatus as $opsiStatus)
                <option value="{{ $opsiStatus }}" @selected($status === $opsiStatus)>{{ $opsiStatus }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Filter</button>
        @if ($sedangDisaring)
            <a href="{{ route('admin.aspirasi.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel daftar aspirasi --}}
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Judul &amp; Ringkasan</th>
                    <th class="p-3">Pengirim</th>
                    <th class="p-3">Jenis / Wilayah</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarAspirasi as $aspirasi)
                    <tr>
                        <td class="p-3 text-gray-600">{{ $daftarAspirasi->firstItem() + $loop->index }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.aspirasi.show', $aspirasi) }}" class="font-medium text-gray-900 hover:text-brand-700 hover:underline">
                                {{ $aspirasi->judul }}
                            </a>
                            <p class="mt-0.5 text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($aspirasi->isi, 80) }}</p>
                        </td>
                        <td class="p-3 font-medium text-gray-800">{{ $aspirasi->warga?->name ?? '-' }}</td>
                        <td class="p-3 text-gray-700">
                            <div>{{ $aspirasi->jenis }}</div>
                            <div class="text-xs text-gray-500">{{ $aspirasi->wilayah?->nama_wilayah ?? 'Umum / Seluruh Kota' }}</div>
                        </td>
                        <td class="p-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Models\AspirasiSaran::warnaStatus($aspirasi->status) }}">
                                {{ $aspirasi->status }}
                            </span>
                        </td>
                        <td class="p-3 text-xs text-gray-600">{{ $aspirasi->created_at?->format('d-m-Y') ?? '-' }}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.aspirasi.show', $aspirasi) }}" class="font-medium text-brand-700 hover:underline">Detail</a>
                                <form method="POST" action="{{ route('admin.aspirasi.destroy', $aspirasi) }}"
                                      onsubmit="return confirm('Hapus aspirasi &quot;{{ addslashes($aspirasi->judul) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            @if ($sedangDisaring)
                                Tidak ada aspirasi atau saran yang cocok dengan filter atau pencarian tersebut.
                            @else
                                Belum ada aspirasi atau saran dari warga.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarAspirasi->links() }}</div>
@endsection
