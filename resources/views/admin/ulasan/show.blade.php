@extends('layouts.app')

@section('title', 'Detail Ulasan Penanganan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.ulasan.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Kembali ke Daftar Ulasan</a>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Detail Ulasan Penanganan</h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Kolom kiri: isi ulasan & ringkasan laporan --}}
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-lg border border-gray-200 bg-white p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-800">
                        {{ str_repeat('★', $ulasan->rating) }}{{ str_repeat('☆', 5 - $ulasan->rating) }}
                        &middot; {{ $ulasan->rating }}/5 ({{ \App\Models\UlasanPenanganan::labelRating($ulasan->rating) }})
                    </span>
                    <time class="text-xs text-gray-500">{{ $ulasan->created_at?->format('d M Y H:i') ?? '-' }}</time>
                </div>

                <div class="mt-4 text-sm">
                    <div class="text-gray-500">Komentar Warga</div>
                    <p class="mt-1 whitespace-pre-line text-gray-900">{{ $ulasan->komentar }}</p>
                </div>
            </section>

            <section class="rounded-lg border border-gray-200 bg-white p-5 text-sm">
                <h2 class="text-base font-semibold text-gray-900">Informasi Laporan Terkait</h2>

                <dl class="mt-4 grid gap-x-6 gap-y-3 sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500">Nomor Tiket</dt>
                        <dd class="font-mono font-medium text-gray-900">{{ $ulasan->laporan?->nomor_tiket ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status Laporan</dt>
                        <dd class="mt-0.5">
                            @if ($ulasan->laporan)
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Models\StatusLaporan::warna((int) $ulasan->laporan->id_status) }}">
                                    {{ $ulasan->laporan->status?->nama_status ?? '-' }}
                                </span>
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Judul Laporan</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->laporan?->judul ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Kategori</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->laporan?->kategori?->nama_kategori ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Unit Penanganan</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->laporan?->unit?->nama_unit ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Kelurahan</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->laporan?->wilayah?->nama_wilayah ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Kecamatan</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->laporan?->wilayah?->induk?->nama_wilayah ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Petugas Lapangan</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->laporan?->petugas?->name ?? '-' }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- Kolom kanan: profil pemberi ulasan --}}
        <aside class="space-y-4">
            <div class="rounded-lg border border-gray-200 bg-white p-5 text-sm">
                <h2 class="text-base font-semibold text-gray-900">Pemberi Ulasan</h2>
                <dl class="mt-3 space-y-3">
                    <div>
                        <dt class="text-gray-500">Nama Warga</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->warga?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->warga?->email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Nomor HP</dt>
                        <dd class="font-medium text-gray-900">{{ $ulasan->warga?->no_hp ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </aside>
    </div>
@endsection
