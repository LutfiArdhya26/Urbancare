@extends('layouts.app')

@section('title', 'Periksa Laporan')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.verifikasi.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Kembali ke daftar</a>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Periksa Laporan</h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Kiri: data laporan --}}
        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-5 lg:col-span-2">
            <div class="flex flex-wrap items-center gap-3">
                <span class="font-mono text-sm text-gray-600">{{ $laporan->nomor_tiket }}</span>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ \App\Models\StatusLaporan::warna((int) $laporan->id_status) }}">{{ $laporan->status?->nama_status }}</span>
            </div>

            <h2 class="text-xl font-semibold text-gray-900">{{ $laporan->judul }}</h2>

            <dl class="grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-gray-500">Kategori pilihan warga</dt>
                    <dd class="font-medium">{{ $laporan->kategori?->nama_kategori ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Tanggal dikirim</dt>
                    <dd class="font-medium">{{ $laporan->created_at?->format('d M Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Kelurahan</dt>
                    <dd class="font-medium">{{ $laporan->wilayah?->nama_wilayah ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Kecamatan</dt>
                    <dd class="font-medium">{{ $laporan->wilayah?->induk?->nama_wilayah ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-gray-500">Alamat lokasi</dt>
                    <dd class="font-medium">{{ $laporan->alamat_lokasi }}</dd>
                </div>
                @if ($laporan->fasilitas)
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Fasilitas</dt>
                        <dd class="font-medium">{{ $laporan->fasilitas->nama_fasilitas }}</dd>
                    </div>
                @endif
                @if ($laporan->latitude !== null && $laporan->longitude !== null)
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Koordinat</dt>
                        <dd class="font-medium">
                            {{ $laporan->latitude }}, {{ $laporan->longitude }}
                            &middot;
                            <a href="https://www.google.com/maps?q={{ $laporan->latitude }},{{ $laporan->longitude }}" target="_blank" rel="noopener" class="text-brand-700 hover:underline">Buka di Google Maps</a>
                        </dd>
                    </div>
                @endif
            </dl>

            <div class="text-sm">
                <div class="text-gray-500">Deskripsi</div>
                <p class="mt-1 whitespace-pre-line text-gray-900">{{ $laporan->deskripsi }}</p>
            </div>

            <div class="rounded-lg bg-gray-50 p-3 text-sm">
                <div class="mb-1 text-gray-500">Pelapor</div>
                <div class="font-medium">{{ $laporan->pelapor?->name ?? '-' }}</div>
                <div class="text-gray-600">{{ $laporan->pelapor?->email ?? '-' }} &middot; {{ $laporan->pelapor?->no_hp ?? '-' }}</div>
            </div>

            <div class="text-sm">
                <div class="mb-2 text-gray-500">Foto kerusakan</div>
                @if ($laporan->fotoKerusakan->isEmpty())
                    <p class="text-gray-500">Tidak ada foto.</p>
                @else
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($laporan->fotoKerusakan as $foto)
                            <a href="{{ $foto->url }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-lg border border-gray-200">
                                <img src="{{ $foto->url }}" alt="Foto kerusakan" class="h-32 w-full object-cover">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Kanan: form Terima / info status --}}
        <div class="space-y-4">
            @if ($menunggu)
                <form method="POST" action="{{ route('admin.verifikasi.terima', $laporan) }}" class="space-y-4 rounded-lg border border-gray-200 bg-white p-5">
                    @csrf
                    <h2 class="text-lg font-semibold text-gray-900">Terima Laporan</h2>

                    <div>
                        <label for="id_kategori" class="mb-1 block text-sm font-medium text-gray-700">Kategori</label>
                        <select id="id_kategori" name="id_kategori" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
                            @foreach ($daftarKategori as $kategori)
                                <option value="{{ $kategori->id_kategori }}" @selected((string) old('id_kategori', $laporan->id_kategori) === (string) $kategori->id_kategori)>{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('id_kategori') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="id_prioritas" class="mb-1 block text-sm font-medium text-gray-700">Prioritas</label>
                        <select id="id_prioritas" name="id_prioritas" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
                            <option value="">— Pilih prioritas —</option>
                            @foreach ($daftarPrioritas as $prioritas)
                                <option value="{{ $prioritas->id_prioritas }}" @selected((string) old('id_prioritas') === (string) $prioritas->id_prioritas)>{{ $prioritas->nama_prioritas }}</option>
                            @endforeach
                        </select>
                        @error('id_prioritas') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <ul class="mt-2 space-y-1 text-xs text-gray-500">
                            @foreach ($daftarPrioritas as $prioritas)
                                @if ($prioritas->kriteria)
                                    <li><span class="font-medium">{{ $prioritas->nama_prioritas }}:</span> {{ $prioritas->kriteria }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <label for="id_unit" class="mb-1 block text-sm font-medium text-gray-700">Unit penanganan</label>
                        <select id="id_unit" name="id_unit" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
                            <option value="">— Pilih unit —</option>
                            @foreach ($daftarUnit as $unit)
                                <option value="{{ $unit->id_unit }}" data-kategori="{{ $unit->id_kategori }}" @selected((string) old('id_unit') === (string) $unit->id_unit)>{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                        @error('id_unit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <p class="mt-1 text-xs text-gray-500">Otomatis dipilih sesuai kategori; Anda tetap bisa memilih unit lain.</p>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Terima Laporan</button>
                </form>

                <script>
                    (function () {
                        var kategori = document.getElementById('id_kategori');
                        var unit = document.getElementById('id_unit');
                        if (!kategori || !unit) return;

                        function pilihUnitSesuaiKategori() {
                            for (var i = 0; i < unit.options.length; i++) {
                                if (unit.options[i].dataset.kategori === kategori.value) {
                                    unit.value = unit.options[i].value;
                                    return;
                                }
                            }
                        }

                        kategori.addEventListener('change', pilihUnitSesuaiKategori);

                        // Pilihan awal: hanya jika belum ada unit terpilih (mis. setelah validasi gagal).
                        if (!unit.value) pilihUnitSesuaiKategori();
                    })();
                </script>

                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <button type="button" id="tombol-tolak"
                            class="w-full rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Tolak</button>

                    <form id="form-tolak" method="POST" action="{{ route('admin.verifikasi.tolak', $laporan) }}"
                          class="mt-4 space-y-3 {{ $errors->has('alasan_penolakan') ? '' : 'hidden' }}"
                          onsubmit="return confirm('Yakin menolak laporan ini?')">
                        @csrf
                        <div>
                            <label for="alasan_penolakan" class="mb-1 block text-sm font-medium text-gray-700">Alasan penolakan</label>
                            <textarea id="alasan_penolakan" name="alasan_penolakan" rows="4" maxlength="500"
                                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none">{{ old('alasan_penolakan') }}</textarea>
                            @error('alasan_penolakan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            <p class="mt-1 text-xs text-gray-500">Contoh: laporan duplikat dengan URB-2026-0003, foto tidak menunjukkan kerusakan.</p>
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Tolak Laporan</button>
                    </form>
                </div>

                <script>
                    document.getElementById('tombol-tolak').addEventListener('click', function () {
                        document.getElementById('form-tolak').classList.toggle('hidden');
                    });
                </script>
            @else
                <div class="rounded-lg border border-blue-200 bg-blue-50 p-5 text-sm text-blue-900">
                    <p>Laporan ini sudah berstatus <strong>{{ $laporan->status?->nama_status }}</strong>.</p>
                    @if ((int) $laporan->id_status === \App\Models\StatusLaporan::DITOLAK && $laporan->alasan_penolakan)
                        <p class="mt-2"><span class="font-medium">Alasan penolakan:</span> {{ $laporan->alasan_penolakan }}</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
