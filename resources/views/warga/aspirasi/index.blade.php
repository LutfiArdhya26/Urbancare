@extends('layouts.warga')

@section('title', 'Aspirasi & Saran Saya')

@section('content')
    @php($sedangDisaring = $cari !== '' || $status !== '')

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Aspirasi &amp; Saran Saya</h1>
            <p class="mt-0.5 text-sm text-gray-600">Sampaikan usulan perbaikan kota dan pantau tanggapan resmi dari admin.</p>
        </div>
        <a href="{{ route('warga.aspirasi.create') }}"
           class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            + Kirim Aspirasi / Saran
        </a>
    </div>

    <form method="GET" action="{{ route('warga.aspirasi.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <input
            type="text"
            name="cari"
            value="{{ $cari }}"
            placeholder="Cari judul atau isi aspirasi..."
            class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"
        >

        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">Semua status</option>
            @foreach ($daftarStatus as $opsiStatus)
                <option value="{{ $opsiStatus }}" @selected($status === $opsiStatus)>{{ $opsiStatus }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Filter</button>
        @if ($sedangDisaring)
            <a href="{{ route('warga.aspirasi.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Reset
            </a>
        @endif
    </form>

    @if ($daftarAspirasi->isEmpty())
        <div class="rounded-lg border border-gray-200 bg-white p-10 text-center">
            @if ($sedangDisaring)
                <p class="text-gray-600">Tidak ada aspirasi atau saran yang cocok dengan filter atau pencarian tersebut.</p>
            @else
                <p class="mb-4 text-gray-600">Kamu belum pernah mengirim aspirasi atau saran.</p>
                <a href="{{ route('warga.aspirasi.create') }}"
                   class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                    Kirim Aspirasi Pertama
                </a>
            @endif
        </div>
    @else
        <div class="space-y-4">
            @foreach ($daftarAspirasi as $aspirasi)
                <article class="rounded-lg border border-gray-200 bg-white p-5 text-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                    {{ $aspirasi->jenis }}
                                </span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Models\AspirasiSaran::warnaStatus($aspirasi->status) }}">
                                    {{ $aspirasi->status }}
                                </span>
                                @if ($aspirasi->tanggapan_admin)
                                    <span class="rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700">
                                        Sudah Ditanggapi Admin
                                    </span>
                                @endif
                            </div>

                            <h2 class="mt-2 text-base font-semibold text-gray-900">
                                <a href="{{ route('warga.aspirasi.show', $aspirasi) }}" class="hover:text-brand-700 hover:underline">
                                    {{ $aspirasi->judul }}
                                </a>
                            </h2>

                            <p class="mt-1 text-gray-600">{{ \Illuminate\Support\Str::limit($aspirasi->isi, 140) }}</p>

                            <p class="mt-2 text-xs text-gray-500">
                                Wilayah: {{ $aspirasi->wilayah?->nama_wilayah ?? 'Umum / Seluruh Kota' }}
                                @if ($aspirasi->wilayah?->induk)
                                    ({{ $aspirasi->wilayah->induk->nama_wilayah }})
                                @endif
                                &middot; Dikirim {{ $aspirasi->created_at?->format('d M Y H:i') ?? '-' }}
                            </p>
                        </div>

                        <a href="{{ route('warga.aspirasi.show', $aspirasi) }}"
                           class="shrink-0 rounded-lg border border-brand-600 px-3.5 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-50">
                            Detail
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $daftarAspirasi->links() }}</div>
    @endif
@endsection
