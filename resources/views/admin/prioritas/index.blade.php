@extends('layouts.app')

@section('title', 'Prioritas')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Prioritas</h1>
        <a href="{{ route('admin.prioritas.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">+ Tambah Prioritas</a>
    </div>

    <form method="GET" action="{{ route('admin.prioritas.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama prioritas..."
               class="w-full max-w-sm rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('admin.prioritas.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Prioritas</th>
                    <th class="p-3">Kriteria</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarPrioritas as $prioritas)
                    <tr>
                        <td class="p-3">{{ $daftarPrioritas->firstItem() + $loop->index }}</td>
                        <td class="p-3 font-medium">{{ $prioritas->nama_prioritas }}</td>
                        <td class="p-3 text-gray-600">{{ \Illuminate\Support\Str::limit($prioritas->kriteria, 80) ?: '-' }}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.prioritas.edit', $prioritas) }}" class="text-brand-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.prioritas.destroy', $prioritas) }}"
                                      onsubmit="return confirm('Hapus prioritas &quot;{{ addslashes($prioritas->nama_prioritas) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">Belum ada prioritas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarPrioritas->links() }}</div>
@endsection
