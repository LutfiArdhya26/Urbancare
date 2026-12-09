@extends('layouts.app')

@section('title', 'Program Pemeliharaan Kota')

@section('content')
    @php($sedangDisaring = $cari !== '' || $status !== '')

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Program Pemeliharaan Kota</h1>
            <p class="mt-0.5 text-sm text-gray-600">Kelola jadwal dan status program pemeliharaan fasilitas kota.</p>
        </div>
        <a href="{{ route('admin.program.create') }}"
           class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            + Tambah Program
        </a>
    </div>

    <form method="GET" action="{{ route('admin.program.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <input
            type="text"
            name="cari"
            value="{{ $cari }}"
            placeholder="Cari nama atau deskripsi program..."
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
            <a href="{{ route('admin.program.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Reset
            </a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Program</th>
                    <th class="p-3">Unit Penanganan</th>
                    <th class="p-3">Wilayah / Fasilitas</th>
                    <th class="p-3">Periode</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarProgram as $program)
                    <tr>
                        <td class="p-3 text-gray-600">{{ $daftarProgram->firstItem() + $loop->index }}</td>
                        <td class="p-3 font-medium text-gray-900">
                            <a href="{{ route('admin.program.show', $program) }}" class="hover:text-brand-700 hover:underline">
                                {{ $program->nama_program }}
                            </a>
                            <p class="mt-0.5 line-clamp-1 text-xs font-normal text-gray-500">{{ \Illuminate\Support\Str::limit($program->deskripsi, 80) }}</p>
                        </td>
                        <td class="p-3">{{ $program->unit?->nama_unit ?? '-' }}</td>
                        <td class="p-3 text-gray-700">
                            <div>{{ $program->wilayah?->nama_wilayah ?? 'Seluruh wilayah' }}</div>
                            @if ($program->fasilitas)
                                <div class="text-xs text-gray-500">{{ $program->fasilitas->nama_fasilitas }}</div>
                            @endif
                        </td>
                        <td class="p-3 text-gray-600">
                            <div>{{ $program->tanggal_mulai?->format('d-m-Y') ?? '-' }}</div>
                            @if ($program->tanggal_selesai)
                                <div class="text-xs text-gray-500">s/d {{ $program->tanggal_selesai->format('d-m-Y') }}</div>
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Models\ProgramPemeliharaan::warnaStatus($program->status) }}">
                                {{ $program->status }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.program.show', $program) }}" class="font-medium text-brand-700 hover:underline">Detail</a>
                                <a href="{{ route('admin.program.edit', $program) }}" class="text-gray-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.program.destroy', $program) }}"
                                      onsubmit="return confirm('Hapus program &quot;{{ addslashes($program->nama_program) }}&quot;?')">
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
                                Tidak ada program pemeliharaan yang cocok dengan filter atau pencarian tersebut.
                            @else
                                Belum ada program pemeliharaan kota.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarProgram->links() }}</div>
@endsection
