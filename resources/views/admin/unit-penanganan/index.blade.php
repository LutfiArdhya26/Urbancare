<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Daftar Unit Penanganan</h1>
        <a href="{{ route('admin.unit-penanganan.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah Unit</a>
    </div>

    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2 text-left">Nama Unit</th>
                <th class="border p-2 text-left">Kontak</th>
                <th class="border p-2 text-left">Keterangan</th>
                <th class="border p-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($units as $unit)
            <tr>
                <td class="border p-2">{{ $unit->nama_unit }}</td>
                <td class="border p-2">{{ $unit->kontak }}</td>
                <td class="border p-2">{{ $unit->keterangan ?? '-' }}</td>
                <td class="border p-2 text-center flex justify-center gap-2">
                    <a href="{{ route('admin.unit-penanganan.edit', $unit->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('admin.unit-penanganan.destroy', $unit->id) }}" method="POST" onsubmit="return confirm('Hapus unit ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-4 text-gray-500">Belum ada data unit penanganan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $units->links() }}</div>
</div>