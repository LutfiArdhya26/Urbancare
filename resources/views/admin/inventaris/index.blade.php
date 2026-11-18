@extends('layouts.app')

@section('title', 'Inventaris Material')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Inventaris Material</h1>
        <a href="{{ route('admin.inventaris.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">+ Tambah Material</a>
    </div>

    <form method="GET" action="{{ route('admin.inventaris.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama material..."
               class="w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">

        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="menipis" value="1" @checked($hanyaMenipis)
                   class="rounded border-gray-300">
            Hanya stok menipis
        </label>

        <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">Cari</button>
        @if ($cari !== '' || $hanyaMenipis)
            <a href="{{ route('admin.inventaris.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Material</th>
                    <th class="p-3">Satuan</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Keterangan</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($daftarMaterial as $material)
                    <tr>
                        <td class="p-3">{{ $daftarMaterial->firstItem() + $loop->index }}</td>
                        <td class="p-3 font-medium">{{ $material->nama_material }}</td>
                        <td class="p-3">{{ $material->satuan }}</td>
                        <td class="p-3">
                            <span class="font-semibold">{{ $material->stok }}</span>
                            @if ($material->stokMenipis())
                                <span class="ml-2 rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">Menipis</span>
                            @endif
                        </td>
                        <td class="p-3 text-gray-600">{{ \Illuminate\Support\Str::limit($material->keterangan, 80) ?: '-' }}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.inventaris.edit', $material) }}" class="text-brand-700 hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.inventaris.destroy', $material) }}"
                                      onsubmit="return confirm('Hapus material &quot;{{ addslashes($material->nama_material) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">Belum ada material.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarMaterial->links() }}</div>
@endsection
