<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Inventaris Material</h1>
        <a href="{{ route('admin.material.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah Material</a>
    </div>

    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2 text-left">Nama Material</th>
                <th class="border p-2 text-left">Satuan</th>
                <th class="border p-2 text-left">Jumlah Stok</th>
                <th class="border p-2 text-left">Deskripsi</th>
                <th class="border p-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $material)
            <tr>
                <td class="border p-2">{{ $material->nama_material }}</td>
                <td class="border p-2">{{ $material->satuan }}</td>
                <td class="border p-2 font-semibold">{{ $material->jumlah_stok }}</td>
                <td class="border p-2">{{ $material->deskripsi ?? '-' }}</td>
                <td class="border p-2 text-center flex justify-center gap-2">
                    <a href="{{ route('admin.material.edit', $material->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('admin.material.destroy', $material->id) }}" method="POST" onsubmit="return confirm('Hapus data material ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center p-4 text-gray-500">Belum ada data material.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $materials->links() }}</div>
</div>