@extends('layouts.app')

@section('title', 'Penugasan Petugas')

@section('content')
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-900">Penugasan Petugas</h1>
        <p class="text-sm text-gray-600">Tugaskan petugas untuk laporan terverifikasi atau ganti petugas sebelum laporan diproses.</p>
    </div>

    <div class="mb-4 flex gap-2 border-b border-gray-200">
        <a href="{{ route('admin.penugasan.index', ['tab' => 'belum']) }}"
           class="border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'belum' ? 'border-brand-600 text-brand-700' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
            Belum Ditugaskan
        </a>
        <a href="{{ route('admin.penugasan.index', ['tab' => 'sudah']) }}"
           class="border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'sudah' ? 'border-brand-600 text-brand-700' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
            Sudah Ditugaskan
        </a>
    </div>

    <form method="GET" action="{{ route('admin.penugasan.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul atau nomor tiket..."
               class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('admin.penugasan.index', ['tab' => $tab]) }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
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
                    <th class="p-3">Prioritas</th>
                    <th class="p-3">Unit</th>
                    @if ($tab === 'sudah')
                        <th class="p-3">Petugas</th>
                    @endif
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarLaporan as $laporan)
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
                        <td class="p-3 font-medium">{{ $laporan->judul }}</td>
                        <td class="p-3">{{ $laporan->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="p-3">{{ $laporan->wilayah?->nama_wilayah ?? '-' }}</td>
                        <td class="p-3">
                            @if ($namaPrioritas)
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $warnaPrioritas }}">{{ $namaPrioritas }}</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="p-3">{{ $laporan->unit?->nama_unit ?? '-' }}</td>
                        @if ($tab === 'sudah')
                            <td class="p-3">{{ $laporan->petugas?->name ?? '-' }}</td>
                        @endif
                        <td class="p-3 text-center">
                            <a href="{{ route('admin.penugasan.show', $laporan) }}"
                               class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-700">
                                {{ $tab === 'sudah' ? 'Ganti Petugas' : 'Tugaskan' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $tab === 'sudah' ? 8 : 7 }}" class="p-6 text-center text-gray-500">
                            {{ $tab === 'sudah' ? 'Belum ada laporan yang sudah ditugaskan.' : 'Belum ada laporan terverifikasi yang menunggu penugasan.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarLaporan->links() }}</div>
@endsection
