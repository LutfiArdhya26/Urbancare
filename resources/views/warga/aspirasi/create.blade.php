@extends('layouts.warga')

@section('title', 'Kirim Aspirasi & Saran')

@section('content')
    <div class="mb-4">
        <a href="{{ route('warga.aspirasi.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Kembali ke Aspirasi Saya</a>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Kirim Aspirasi &amp; Saran</h1>
        <p class="mt-0.5 text-sm text-gray-600">Sampaikan gagasan, saran, atau usulan peningkatan fasilitas kota kepada pemerintah daerah.</p>
    </div>

    <form method="POST" action="{{ route('warga.aspirasi.store') }}" class="max-w-2xl space-y-4 rounded-lg border border-gray-200 bg-white p-6">
        @csrf

        <div>
            <label for="judul" class="block text-sm font-medium text-gray-700">Judul Aspirasi / Saran <span class="text-red-600">*</span></label>
            <input
                type="text"
                id="judul"
                name="judul"
                maxlength="150"
                required
                value="{{ old('judul') }}"
                placeholder="Contoh: Usulan Penambahan Tempat Sampah Terpilah di Taman Kota"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"
            >
            @error('judul')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Masukan <span class="text-red-600">*</span></label>
                <select
                    id="jenis"
                    name="jenis"
                    required
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"
                >
                    @foreach ($daftarJenis as $opsiJenis)
                        <option value="{{ $opsiJenis }}" @selected(old('jenis', \App\Models\AspirasiSaran::JENIS_ASPIRASI) === $opsiJenis)>
                            {{ $opsiJenis }}
                        </option>
                    @endforeach
                </select>
                @error('jenis')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="id_wilayah" class="block text-sm font-medium text-gray-700">Wilayah / Kelurahan <span class="text-xs font-normal text-gray-500">(opsional)</span></label>
                <select
                    id="id_wilayah"
                    name="id_wilayah"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"
                >
                    <option value="">&mdash; Umum / Seluruh Kota &mdash;</option>
                    @foreach ($daftarWilayah as $wilayah)
                        <option value="{{ $wilayah->id_wilayah }}" @selected((string) old('id_wilayah') === (string) $wilayah->id_wilayah)>
                            {{ $wilayah->nama_wilayah }}@if ($wilayah->induk) ({{ $wilayah->induk->nama_wilayah }})@endif
                        </option>
                    @endforeach
                </select>
                @error('id_wilayah')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="isi" class="block text-sm font-medium text-gray-700">Isi Aspirasi / Saran <span class="text-red-600">*</span></label>
            <textarea
                id="isi"
                name="isi"
                rows="5"
                minlength="10"
                maxlength="3000"
                required
                placeholder="Tuliskan detail aspirasi, saran, atau usulanmu secara jelas..."
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"
            >{{ old('isi') }}</textarea>
            @error('isi')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                Kirim Aspirasi
            </button>
            <a href="{{ route('warga.aspirasi.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Batal
            </a>
        </div>
    </form>
@endsection
