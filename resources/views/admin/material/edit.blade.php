<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Ubah Data Material</h1>
    <form action="{{ route('admin.material.update', $material->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block mb-1">Nama Material</label>
            <input type="text" name="nama_material" value="{{ old('nama_material', $material->nama_material) }}" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Satuan</label>
            <input type="text" name="satuan" value="{{ old('satuan', $material->satuan) }}" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Jumlah Stok</label>
            <input type="number" name="jumlah_stok" min="0" value="{{ old('jumlah_stok', $material->jumlah_stok) }}" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full border p-2 rounded">{{ old('deskripsi', $material->deskripsi) }}</textarea>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('admin.material.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </form>
</div>