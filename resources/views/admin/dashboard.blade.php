@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
            <p class="mt-1 text-base text-gray-700">Selamat datang, {{ auth()->user()->name }}</p>
            <p class="text-sm text-gray-500">Ringkasan operasional laporan warga dan program pemeliharaan kota.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if (\Illuminate\Support\Facades\Route::has('admin.verifikasi.index'))
                <a href="{{ route('admin.verifikasi.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Verifikasi Laporan
                </a>
            @endif
            @if (\Illuminate\Support\Facades\Route::has('admin.penugasan.index'))
                <a href="{{ route('admin.penugasan.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Penugasan Petugas
                </a>
            @endif
            @if (\Illuminate\Support\Facades\Route::has('admin.program.index'))
                <a href="{{ route('admin.program.index') }}"
                   class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                    Program Pemeliharaan
                </a>
            @endif
        </div>
    </div>

    {{-- Kartu statistik laporan warga --}}
    <section class="mb-6">
        <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Statistik Laporan Warga</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Total Laporan</div>
                <div class="mt-2 text-2xl font-bold text-gray-900">{{ $ringkasanLaporan['total'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Menunggu Verifikasi</div>
                <div class="mt-2 text-2xl font-bold text-gray-700">{{ $ringkasanLaporan['menunggu_verifikasi'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Dalam Penanganan</div>
                <div class="mt-2 text-2xl font-bold text-amber-700">{{ $ringkasanLaporan['dalam_penanganan'] }}</div>
                <div class="mt-1 text-xs text-gray-500">
                    {{ $ringkasanLaporan['ditugaskan'] }} ditugaskan &middot; {{ $ringkasanLaporan['diproses'] }} diproses
                </div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Selesai</div>
                <div class="mt-2 text-2xl font-bold text-green-700">{{ $ringkasanLaporan['selesai'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Ditolak</div>
                <div class="mt-2 text-2xl font-bold text-red-700">{{ $ringkasanLaporan['ditolak'] }}</div>
            </div>
        </div>
    </section>

    {{-- Kartu statistik program pemeliharaan kota --}}
    <section class="mb-6">
        <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Ringkasan Program Pemeliharaan Kota</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Total Program</div>
                <div class="mt-2 text-2xl font-bold text-gray-900">{{ $ringkasanProgram['total'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Sedang Berjalan</div>
                <div class="mt-2 text-2xl font-bold text-amber-700">{{ $ringkasanProgram['berjalan'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Terjadwal</div>
                <div class="mt-2 text-2xl font-bold text-blue-700">{{ $ringkasanProgram['terjadwal'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Selesai</div>
                <div class="mt-2 text-2xl font-bold text-emerald-700">{{ $ringkasanProgram['selesai'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-xs font-medium text-gray-500">Ditunda</div>
                <div class="mt-2 text-2xl font-bold text-red-700">{{ $ringkasanProgram['ditunda'] }}</div>
            </div>
        </div>
    </section>

    {{-- Distribusi status dan kategori laporan --}}
    <div class="mb-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-lg border border-gray-200 bg-white p-5">
            <h2 class="text-base font-semibold text-gray-900">Distribusi Status Laporan</h2>
            @if ($distribusiStatus->isEmpty())
                <p class="mt-3 text-sm text-gray-500">Data status laporan belum tersedia.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($distribusiStatus as $item)
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item['warna'] }}">
                                    {{ $item['nama_status'] }}
                                </span>
                                <span class="font-medium text-gray-700">
                                    {{ $item['jumlah'] }} <span class="text-xs text-gray-500">({{ $item['persentase'] }}%)</span>
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full bg-brand-600" style="width: {{ min(100, $item['persentase']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-5">
            <h2 class="text-base font-semibold text-gray-900">Distribusi Laporan per Kategori</h2>
            @if ($distribusiKategori->isEmpty())
                <p class="mt-3 text-sm text-gray-500">Belum ada kategori masalah yang terdaftar.</p>
            @else
                <ul class="mt-4 divide-y divide-gray-100 text-sm">
                    @foreach ($distribusiKategori as $kategori)
                        <li class="flex items-center justify-between py-2.5">
                            <span class="font-medium text-gray-800">{{ $kategori->nama_kategori }}</span>
                            <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700">
                                {{ (int) $kategori->total }} laporan
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    {{-- Laporan terbaru & Program pemeliharaan kota --}}
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-lg border border-gray-200 bg-white p-5 lg:col-span-2">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-semibold text-gray-900">Laporan Terbaru</h2>
                @if (\Illuminate\Support\Facades\Route::has('admin.verifikasi.index'))
                    <a href="{{ route('admin.verifikasi.index') }}" class="text-xs font-medium text-brand-700 hover:underline">
                        Lihat antrean verifikasi &rarr;
                    </a>
                @endif
            </div>

            @if ($laporanTerbaru->isEmpty())
                <p class="py-6 text-center text-sm text-gray-500">Belum ada laporan masuk.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs text-gray-600">
                            <tr>
                                <th class="p-2.5">Tiket</th>
                                <th class="p-2.5">Laporan</th>
                                <th class="p-2.5">Status</th>
                                <th class="p-2.5">Tanggal</th>
                                <th class="p-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($laporanTerbaru as $laporan)
                                <tr>
                                    <td class="p-2.5 font-mono text-xs text-gray-600">{{ $laporan->nomor_tiket }}</td>
                                    <td class="p-2.5">
                                        <div class="font-medium text-gray-900">{{ $laporan->judul }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $laporan->pelapor?->name ?? '-' }}
                                            &middot; {{ $laporan->kategori?->nama_kategori ?? '-' }}
                                            @if ($laporan->wilayah)
                                                &middot; {{ $laporan->wilayah->nama_wilayah }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-2.5">
                                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Models\StatusLaporan::warna((int) $laporan->id_status) }}">
                                            {{ $laporan->status?->nama_status ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="p-2.5 text-xs text-gray-600">{{ $laporan->created_at?->format('d-m-Y') ?? '-' }}</td>
                                    <td class="p-2.5 text-right text-xs">
                                        @if ((int) $laporan->id_status === \App\Models\StatusLaporan::MENUNGGU_VERIFIKASI && \Illuminate\Support\Facades\Route::has('admin.verifikasi.show'))
                                            <a href="{{ route('admin.verifikasi.show', $laporan) }}" class="font-medium text-brand-700 hover:underline">Verifikasi</a>
                                        @elseif (in_array((int) $laporan->id_status, [\App\Models\StatusLaporan::DIVERIFIKASI, \App\Models\StatusLaporan::DITUGASKAN], true) && \Illuminate\Support\Facades\Route::has('admin.penugasan.show'))
                                            <a href="{{ route('admin.penugasan.show', $laporan) }}" class="font-medium text-brand-700 hover:underline">Penugasan</a>
                                        @elseif (\Illuminate\Support\Facades\Route::has('admin.verifikasi.show'))
                                            <a href="{{ route('admin.verifikasi.show', $laporan) }}" class="text-gray-600 hover:underline">Detail</a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-5">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-semibold text-gray-900">Program Pemeliharaan</h2>
                @if (\Illuminate\Support\Facades\Route::has('admin.program.index'))
                    <a href="{{ route('admin.program.index') }}" class="text-xs font-medium text-brand-700 hover:underline">
                        Kelola semua &rarr;
                    </a>
                @endif
            </div>

            @if ($programTerbaru->isEmpty())
                <div class="py-6 text-center text-sm text-gray-500">
                    <p>Belum ada program pemeliharaan kota.</p>
                    @if (\Illuminate\Support\Facades\Route::has('admin.program.create'))
                        <a href="{{ route('admin.program.create') }}"
                           class="mt-3 inline-block rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-700">
                            + Tambah Program
                        </a>
                    @endif
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($programTerbaru as $program)
                        <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 text-sm">
                            <div class="flex items-start justify-between gap-2">
                                @if (\Illuminate\Support\Facades\Route::has('admin.program.show'))
                                    <a href="{{ route('admin.program.show', $program) }}" class="font-medium text-gray-900 hover:text-brand-700 hover:underline">
                                        {{ $program->nama_program }}
                                    </a>
                                @else
                                    <span class="font-medium text-gray-900">{{ $program->nama_program }}</span>
                                @endif
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold {{ \App\Models\ProgramPemeliharaan::warnaStatus($program->status) }}">
                                    {{ $program->status }}
                                </span>
                            </div>
                            <div class="mt-1 text-xs text-gray-600">
                                {{ $program->unit?->nama_unit ?? '-' }}
                                @if ($program->wilayah)
                                    &middot; {{ $program->wilayah->nama_wilayah }}
                                @endif
                            </div>
                            <div class="mt-1 text-xs text-gray-500">
                                Mulai {{ $program->tanggal_mulai?->format('d M Y') ?? '-' }}
                                @if ($program->tanggal_selesai)
                                    &ndash; {{ $program->tanggal_selesai->format('d M Y') }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
