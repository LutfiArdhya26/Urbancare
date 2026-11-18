@php
    $tingkat = old('tingkat', $wilayah->tingkat ?? 'kecamatan');
    $idInduk = old('id_induk', $wilayah->id_induk);
@endphp

<div class="space-y-4">
    <div>
        <label for="nama_wilayah" class="block text-sm font-medium text-gray-700">Nama Wilayah</label>
        <input type="text" id="nama_wilayah" name="nama_wilayah" maxlength="100" required
               value="{{ old('nama_wilayah', $wilayah->nama_wilayah) }}"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
    </div>

    <div>
        <label for="tingkat" class="block text-sm font-medium text-gray-700">Tingkat</label>
        @if ($kunciTingkat)
            <input type="hidden" name="tingkat" value="kecamatan">
            <select id="tingkat" disabled class="mt-1 w-full rounded-lg border border-gray-200 bg-gray-100 px-3 py-2 text-sm">
                <option>Kecamatan</option>
            </select>
            <p class="mt-1 text-xs text-gray-500">Tingkat tidak dapat diubah karena kecamatan ini masih memiliki kelurahan.</p>
        @else
            <select id="tingkat" name="tingkat" required
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
                <option value="kecamatan" @selected($tingkat === 'kecamatan')>Kecamatan</option>
                <option value="kelurahan" @selected($tingkat === 'kelurahan')>Kelurahan</option>
            </select>
        @endif
    </div>

    <div id="blok-induk" @if ($tingkat !== 'kelurahan') class="hidden" @endif>
        <label for="id_induk" class="block text-sm font-medium text-gray-700">Kecamatan Induk</label>
        <select id="id_induk" name="id_induk"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
            <option value="">— Pilih kecamatan —</option>
            @foreach ($daftarKecamatan as $kecamatan)
                <option value="{{ $kecamatan->id_wilayah }}" @selected((string) $idInduk === (string) $kecamatan->id_wilayah)>
                    {{ $kecamatan->nama_wilayah }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button>
        <a href="{{ route('admin.wilayah.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Batal</a>
    </div>
</div>

<script>
    (function () {
        var tingkat = document.getElementById('tingkat');
        var blok = document.getElementById('blok-induk');
        var induk = document.getElementById('id_induk');

        function perbarui() {
            var kelurahan = tingkat.value === 'kelurahan';
            blok.classList.toggle('hidden', !kelurahan);
            induk.disabled = !kelurahan;
        }

        if (tingkat && !tingkat.disabled) {
            tingkat.addEventListener('change', perbarui);
            perbarui();
        } else {
            induk.disabled = true;
        }
    })();
</script>
