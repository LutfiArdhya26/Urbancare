<div class="space-y-4">
    <div>
        <label for="nama_material" class="block text-sm font-medium text-gray-700">Nama Material</label>
        <input type="text" id="nama_material" name="nama_material" maxlength="100" required
               value="{{ old('nama_material', $inventaris->nama_material) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="satuan" class="block text-sm font-medium text-gray-700">Satuan</label>
            <input type="text" id="satuan" name="satuan" maxlength="20" required placeholder="mis. sak, ton, meter"
                   value="{{ old('satuan', $inventaris->satuan) }}"
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
        </div>

        <div>
            <label for="stok" class="block text-sm font-medium text-gray-700">Stok</label>
            <input type="number" id="stok" name="stok" min="0" step="1" required
                   value="{{ old('stok', $inventaris->stok) }}"
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
        </div>
    </div>

    <div>
        <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan <span class="text-gray-400">(opsional)</span></label>
        <textarea id="keterangan" name="keterangan" rows="4" maxlength="500"
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">{{ old('keterangan', $inventaris->keterangan) }}</textarea>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button>
        <a href="{{ route('admin.inventaris.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Batal</a>
    </div>
</div>
