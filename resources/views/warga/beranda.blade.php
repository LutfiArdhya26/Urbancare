@extends('layouts.warga')

@section('title', 'Beranda')

@section('content')
    @php
        $tombol = [
            ['label' => 'Buat Laporan', 'route' => 'warga.laporan.create', 'utama' => true],
            ['label' => 'Lacak Laporan', 'route' => 'warga.lacak', 'utama' => false],
        ];
        $langkah = [
            ['Lapor', 'Warga mengisi laporan kerusakan lengkap dengan lokasi dan foto.'],
            ['Diverifikasi Admin', 'Admin memeriksa laporan dan menentukan prioritasnya.'],
            ['Ditangani Petugas', 'Petugas lapangan ditugaskan untuk memperbaiki fasilitas.'],
            ['Selesai', 'Laporan ditutup dan kamu bisa memantau hasilnya.'],
        ];
    @endphp

    @auth
        <p class="mb-4 text-lg font-medium text-brand-700">Halo, {{ auth()->user()->name }}</p>
    @endauth

    {{-- Hero --}}
    <section class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-700 px-8 py-14 text-white shadow">
        <h1 class="max-w-2xl text-3xl font-bold leading-tight md:text-4xl">Laporkan Kerusakan Fasilitas Kota dengan Mudah</h1>
        <p class="mt-4 max-w-2xl text-white/90">
            UrbanCare menghubungkan warga, admin, dan petugas untuk mewujudkan kota yang lebih layak huni
            sejalan dengan SDG 11: Kota dan Permukiman yang Berkelanjutan.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            @foreach ($tombol as $t)
                @if (\Illuminate\Support\Facades\Route::has($t['route']))
                    <a href="{{ route($t['route']) }}"
                       class="rounded-lg px-5 py-2.5 text-sm font-semibold {{ $t['utama'] ? 'bg-white text-brand-700 hover:bg-brand-50' : 'border border-white/70 text-white hover:bg-white/10' }}">
                        {{ $t['label'] }}
                    </a>
                @else
                    <span class="inline-flex cursor-not-allowed items-center gap-2 rounded-lg bg-white/20 px-5 py-2.5 text-sm font-semibold text-white/70" title="Fitur ini belum tersedia">
                        {{ $t['label'] }}
                        <span class="rounded bg-white/25 px-1.5 py-0.5 text-[10px] font-medium uppercase tracking-wide">Segera</span>
                    </span>
                @endif
            @endforeach
        </div>
    </section>

    {{-- Cara kerja --}}
    <section class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900">Cara Kerja</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($langkah as $i => [$judul, $isi])
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ $i + 1 }}</span>
                    <h3 class="mt-3 font-semibold text-gray-900">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Jenis masalah --}}
    <section class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900">Jenis Masalah yang Bisa Dilaporkan</h2>

        @if ($daftarKategori->isEmpty())
            <p class="mt-4 text-gray-500">Kategori belum tersedia.</p>
        @else
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftarKategori as $kategori)
                    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-black/5">
                        <h3 class="font-semibold text-brand-700">{{ $kategori->nama_kategori }}</h3>
                        @if ($kategori->deskripsi)
                            <p class="mt-1 text-sm text-gray-600">{{ $kategori->deskripsi }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
