<div class="space-y-4">
    <div>
        <label for="nama_unit" class="block text-sm font-medium text-gray-700">Nama Unit</label>
        <input type="text" id="nama_unit" name="nama_unit" maxlength="100" required
               value="{{ old('nama_unit', $unit->nama_unit) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
    </div>

    <div>
        <label for="id_kategori" class="block text-sm font-medium text-gray-700">Kategori yang Ditangani <span class="text-gray-400">(opsional)</span></label>
        <select id="id_kategori" name="id_kategori"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">— Tidak terikat kategori —</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->id_kategori }}" @selected((string) old('id_kategori', $unit->id_kategori) === (string) $kategori->id_kategori)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="kontak" class="block text-sm font-medium text-gray-700">Kontak <span class="text-gray-400">(opsional)</span></label>
        <input type="text" id="kontak" name="kontak" maxlength="50"
               value="{{ old('kontak', $unit->kontak) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
    </div>

    <div>
        <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan <span class="text-gray-400">(opsional)</span></label>
        <textarea id="keterangan" name="keterangan" rows="4" maxlength="500"
                  class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">{{ old('keterangan', $unit->keterangan) }}</textarea>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button>
        <a href="{{ route('admin.unit.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Batal</a>
    </div>
</div>
