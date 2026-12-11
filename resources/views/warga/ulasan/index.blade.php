@extends('layouts.warga')

@section('title', 'Ulasan Penanganan Saya')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Ulasan Penanganan Saya</h1>
            <p class="mt-0.5 text-sm text-gray-600">Berikan penilaian atas penanganan laporan yang sudah selesai dan lihat riwayat ulasanmu.</p>
        </div>
        @if (\Illuminate\Support\Facades\Route::has('warga.laporan.index'))
            <a href="{{ route('warga.laporan.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Lihat Laporan Saya
            </a>
        @endif
    </div>

    {{-- Laporan selesai yang siap diulas --}}
    <section class="mb-8">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Laporan Selesai Siap Diulas</h2>
            <span class="text-xs text-gray-500">{{ $laporanSiapDiulas->total() }} laporan</span>
        </div>

        @if ($laporanSiapDiulas->isEmpty())
            <div class="rounded-lg border border-gray-200 bg-white p-6 text-center text-sm text-gray-500">
                Tidak ada laporan berstatus Selesai yang menunggu ulasan saat ini.
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($laporanSiapDiulas as $laporan)
                    <div class="flex flex-col justify-between rounded-lg border border-gray-200 bg-white p-4">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-mono text-xs text-gray-500">{{ $laporan->nomor_tiket }}</span>
                                <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-700">Selesai</span>
                            </div>
                            <h3 class="mt-2 font-semibold text-gray-900">{{ $laporan->judul }}</h3>
                            <p class="mt-1 text-xs text-gray-600">
                                {{ $laporan->kategori?->nama_kategori ?? '-' }}
                                &middot; {{ $laporan->wilayah?->nama_wilayah ?? '-' }}
                                @if ($laporan->unit)
                                    &middot; {{ $laporan->unit->nama_unit }}
                                @endif
                            </p>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                            @if (\Illuminate\Support\Facades\Route::has('warga.laporan.show'))
                                <a href="{{ route('warga.laporan.show', $laporan) }}" class="text-xs text-gray-600 hover:underline">
                                    Lihat Detail Laporan
                                </a>
                            @else
                                <span></span>
                            @endif
                            <a href="{{ route('warga.ulasan.create', $laporan) }}"
                               class="rounded-lg bg-brand-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-700">
                                Beri Ulasan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">{{ $laporanSiapDiulas->links() }}</div>
        @endif
    </section>

    {{-- Riwayat ulasan yang sudah dikirim --}}
    <section>
        <h2 class="mb-3 text-lg font-semibold text-gray-900">Riwayat Ulasan Saya</h2>

        @if ($daftarUlasan->isEmpty())
            <div class="rounded-lg border border-gray-200 bg-white p-8 text-center text-sm text-gray-500">
                Kamu belum pernah mengirimkan ulasan penanganan.
            </div>
        @else
            <div class="space-y-4">
                @foreach ($daftarUlasan as $ulasan)
                    <article class="rounded-lg border border-gray-200 bg-white p-5 text-sm">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs text-gray-500">{{ $ulasan->laporan?->nomor_tiket ?? '-' }}</span>
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                        {{ str_repeat('★', $ulasan->rating) }}{{ str_repeat('☆', 5 - $ulasan->rating) }}
                                        ({{ $ulasan->rating }}/5 &middot; {{ \App\Models\UlasanPenanganan::labelRating($ulasan->rating) }})
                                    </span>
                                </div>
                                <h3 class="mt-1.5 font-semibold text-gray-900">
                                    @if ($ulasan->laporan && \Illuminate\Support\Facades\Route::has('warga.laporan.show'))
                                        <a href="{{ route('warga.laporan.show', $ulasan->laporan) }}" class="hover:text-brand-700 hover:underline">
                                            {{ $ulasan->laporan->judul }}
                                        </a>
                                    @else
                                        {{ $ulasan->laporan?->judul ?? '-' }}
                                    @endif
                                </h3>
                                <p class="mt-0.5 text-xs text-gray-500">
                                    {{ $ulasan->laporan?->kategori?->nama_kategori ?? '-' }}
                                    &middot; {{ $ulasan->laporan?->wilayah?->nama_wilayah ?? '-' }}
                                    @if ($ulasan->laporan?->unit)
                                        &middot; {{ $ulasan->laporan->unit->nama_unit }}
                                    @endif
                                </p>
                            </div>
                            <time class="text-xs text-gray-500">{{ $ulasan->created_at?->format('d M Y H:i') ?? '-' }}</time>
                        </div>

                        <p class="mt-3 whitespace-pre-line text-gray-800">{{ $ulasan->komentar }}</p>

                        <div class="mt-4 flex items-center gap-3 border-t border-gray-100 pt-3 text-xs">
                            <a href="{{ route('warga.ulasan.edit', $ulasan) }}" class="font-medium text-gray-700 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('warga.ulasan.destroy', $ulasan) }}"
                                  onsubmit="return confirm('Hapus ulasan untuk laporan {{ $ulasan->laporan?->nomor_tiket }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-4">{{ $daftarUlasan->links() }}</div>
        @endif
    </section>
@endsection
