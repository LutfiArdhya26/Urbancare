@extends('layouts.warga')

@section('title', 'Detail Aspirasi & Saran')

@section('content')
    <div class="mb-6">
        <a href="{{ route('warga.aspirasi.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Kembali ke Aspirasi Saya</a>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">{{ $aspirasi->judul }}</h1>
        <div class="mt-2 flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">{{ $aspirasi->jenis }}</span>
            <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ \App\Models\AspirasiSaran::warnaStatus($aspirasi->status) }}">
                {{ $aspirasi->status }}
            </span>
            <span class="text-xs text-gray-500">Dikirim pada {{ $aspirasi->created_at?->format('d M Y H:i') ?? '-' }}</span>
        </div>
    </div>

    <div class="space-y-6">
        {{-- Isi aspirasi warga --}}
        <section class="rounded-lg border border-gray-200 bg-white p-5 text-sm">
            <dl class="mb-4 grid gap-4 border-b border-gray-100 pb-4 sm:grid-cols-2">
                <div>
                    <dt class="text-gray-500">Jenis Masukan</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">{{ $aspirasi->jenis }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Wilayah</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">
                        {{ $aspirasi->wilayah?->nama_wilayah ?? 'Umum / Seluruh Kota' }}
                        @if ($aspirasi->wilayah?->induk)
                            ({{ $aspirasi->wilayah->induk->nama_wilayah }})
                        @endif
                    </dd>
                </div>
            </dl>

            <div>
                <div class="text-gray-500">Isi Aspirasi / Saran</div>
                <p class="mt-1 whitespace-pre-line text-gray-900">{{ $aspirasi->isi }}</p>
            </div>
        </section>

        {{-- Tanggapan resmi admin --}}
        <section class="rounded-lg border border-gray-200 bg-white p-5 text-sm">
            <h2 class="text-base font-semibold text-gray-900">Tanggapan Resmi Admin</h2>

            @if ($aspirasi->tanggapan_admin)
                <div class="mt-3 rounded-lg border border-green-200 bg-green-50 p-4">
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2 text-xs text-green-800">
                        <span class="font-semibold">{{ $aspirasi->adminPenanggap?->name ?? 'Admin UrbanCare' }}</span>
                        <time>{{ $aspirasi->ditanggapi_pada?->format('d M Y H:i') ?? '-' }}</time>
                    </div>
                    <p class="whitespace-pre-line text-green-950">{{ $aspirasi->tanggapan_admin }}</p>
                </div>
            @else
                <p class="mt-3 text-gray-500">Aspirasi Anda sedang menunggu peninjauan dan tanggapan resmi dari admin.</p>
            @endif
        </section>
    </div>
@endsection
