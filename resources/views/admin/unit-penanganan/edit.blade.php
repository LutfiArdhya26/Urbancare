<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Edit Unit Penanganan</h1>
    <form action="{{ route('admin.unit-penanganan.update', $unitPenanganan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block mb-1">Nama Unit</label>
            <input type="text" name="nama_unit" value="{{ old('nama_unit', $unitPenanganan->nama_unit) }}" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Kontak / No. Telepon</label>
            <input type="text" name="kontak" value="{{ old('kontak', $unitPenanganan->kontak) }}" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Keterangan</label>
            <textarea name="keterangan" rows="3" class="w-full border p-2 rounded">{{ old('keterangan', $unitPenanganan->keterangan) }}</textarea>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('admin.unit-penanganan.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </form>
</div>