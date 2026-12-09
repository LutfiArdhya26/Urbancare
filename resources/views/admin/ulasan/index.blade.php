@extends('layouts.app')

@section('title', 'Ulasan Penanganan Warga')

@section('content')
    @php($sedangDisaring = $cari !== '' || $rating !== '')

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Ulasan Penanganan Warga</h1>
        <p class="mt-0.5 text-sm text-gray-600">Pantau tingkat kepuasan warga terhadap laporan yang telah selesai ditangani.</p>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs font-medium text-gray-500">Total Ulasan</div>
            <div class="mt-2 text-2xl font-bold text-gray-900">{{ $totalUlasan }}</div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs font-medium text-gray-500">Rata-rata Rating</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-amber-600">{{ number_format($rataRataRating, 2) }}</span>
                <span class="text-sm text-gray-500">/ 5.00</span>
            </div>
        </div>
    </div>

    {{-- Form pencarian & filter rating --}}
    <form method="GET" action="{{ route('admin.ulasan.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <input
            type="text"
            name="cari"
            value="{{ $cari }}"
            placeholder="Cari no. tiket, judul laporan, warga, atau komentar..."
            class="w-full max-w-sm rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"
        >

        <select name="rating" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">Semua rating</option>
            @for ($nilai = 5; $nilai >= 1; $nilai--)
                <option value="{{ $nilai }}" @selected($rating === (string) $nilai)>
                    {{ $nilai }} Bintang ({{ \App\Models\UlasanPenanganan::labelRating($nilai) }})
                </option>
            @endfor
        </select>

        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Filter</button>
        @if ($sedangDisaring)
            <a href="{{ route('admin.ulasan.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel daftar ulasan --}}
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Laporan</th>
                    <th class="p-3">Warga</th>
                    <th class="p-3">Rating</th>
                    <th class="p-3">Komentar</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarUlasan as $ulasan)
                    <tr>
                        <td class="p-3 text-gray-600">{{ $daftarUlasan->firstItem() + $loop->index }}</td>
                        <td class="p-3">
                            <div class="font-mono text-xs text-gray-500">{{ $ulasan->laporan?->nomor_tiket ?? '-' }}</div>
                            <div class="font-medium text-gray-900">{{ $ulasan->laporan?->judul ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $ulasan->laporan?->unit?->nama_unit ?? '-' }}</div>
                        </td>
                        <td class="p-3 font-medium text-gray-800">{{ $ulasan->warga?->name ?? '-' }}</td>
                        <td class="p-3">
                            <span class="inline-block rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                {{ str_repeat('★', $ulasan->rating) }}{{ str_repeat('☆', 5 - $ulasan->rating) }}
                                ({{ $ulasan->rating }}/5)
                            </span>
                        </td>
                        <td class="p-3 text-gray-700">{{ \Illuminate\Support\Str::limit($ulasan->komentar, 80) }}</td>
                        <td class="p-3 text-xs text-gray-600">{{ $ulasan->created_at?->format('d-m-Y') ?? '-' }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('admin.ulasan.show', $ulasan) }}" class="font-medium text-brand-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            @if ($sedangDisaring)
                                Tidak ada ulasan yang cocok dengan filter atau pencarian tersebut.
                            @else
                                Belum ada ulasan penanganan dari warga.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarUlasan->links() }}</div>
@endsection
