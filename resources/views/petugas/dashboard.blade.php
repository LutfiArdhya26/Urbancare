@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Petugas</h1>
        <p class="mt-1 text-base text-gray-700">Selamat datang, {{ auth()->user()->name }}</p>
    </div>

    {{-- Kartu jumlah tugas --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        @foreach ($kartuStatus as $kartu)
            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">{{ $kartu['label'] }}</span>
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $kartu['warna'] }}">{{ $kartu['label'] }}</span>
                </div>
                <p class="mt-3 text-3xl font-bold text-gray-900">{{ $kartu['jumlah'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Tugas aktif --}}
    <div class="mb-6">
        <h2 class="mb-3 text-lg font-semibold text-gray-900">Tugas Aktif</h2>

        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3">No. Tiket</th>
                        <th class="p-3">Judul</th>
                        <th class="p-3">Kelurahan</th>
                        <th class="p-3">Prioritas</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Terakhir diperbarui</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php
                        $tautanTugasTersedia = \Illuminate\Support\Facades\Route::has('petugas.tugas.show');
                    @endphp
                    @forelse ($tugasAktif as $laporan)
                        @php
                            $namaPrioritas = $laporan->prioritas?->nama_prioritas;
                            $warnaPrioritas = match ($namaPrioritas) {
                                'Tinggi' => 'bg-red-100 text-red-700',
                                'Sedang' => 'bg-yellow-100 text-yellow-700',
                                'Rendah' => 'bg-green-100 text-green-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr>
                            <td class="p-3 font-mono text-xs">{{ $laporan->nomor_tiket }}</td>
                            <td class="p-3 font-medium">
                                @if ($tautanTugasTersedia)
                                    <a href="{{ route('petugas.tugas.show', $laporan) }}" class="text-brand-700 hover:underline">
                                        {{ $laporan->judul }}
                                    </a>
                                @else
                                    {{ $laporan->judul }}
                                @endif
                            </td>
                            <td class="p-3">{{ $laporan->wilayah?->nama_wilayah ?? '-' }}</td>
                            <td class="p-3">
                                @if ($namaPrioritas)
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $warnaPrioritas }}">{{ $namaPrioritas }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Models\StatusLaporan::warna((int) $laporan->id_status) }}">
                                    {{ $laporan->status?->nama_status }}
                                </span>
                            </td>
                            <td class="p-3 text-gray-600">{{ $laporan->updated_at?->diffForHumans() ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">Belum ada tugas aktif untuk Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Jadwal terdekat (tampil hanya jika model & tabel PBI-08 sudah tersedia) --}}
    @if ($jadwalTersedia)
        <div>
            <h2 class="mb-3 text-lg font-semibold text-gray-900">Jadwal Terdekat</h2>

            <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-3">Tanggal kunjungan</th>
                            <th class="p-3">Estimasi selesai</th>
                            <th class="p-3">Laporan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($jadwalTerdekat as $jadwal)
                            @php
                                $laporanTerkait = $laporanJadwal->get($jadwal->id_laporan);
                            @endphp
                            <tr>
                                <td class="p-3">
                                    {{ $jadwal->tanggal_kunjungan ? \Illuminate\Support\Carbon::parse($jadwal->tanggal_kunjungan)->format('d M Y') : '-' }}
                                </td>
                                <td class="p-3">
                                    {{ $jadwal->estimasi_selesai ? \Illuminate\Support\Carbon::parse($jadwal->estimasi_selesai)->format('d M Y') : '-' }}
                                </td>
                                <td class="p-3">
                                    @if ($laporanTerkait)
                                        <span class="font-mono text-xs text-gray-600">{{ $laporanTerkait->nomor_tiket }}</span>
                                        <span class="ml-1 font-medium">{{ $laporanTerkait->judul }}</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-6 text-center text-gray-500">Belum ada jadwal kunjungan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
