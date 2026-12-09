@extends('layouts.app')

@section('title', 'Detail Program Pemeliharaan')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('admin.program.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Kembali ke Daftar Program</a>
            <h1 class="mt-1 text-2xl font-bold text-gray-900">{{ $program->nama_program }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ \App\Models\ProgramPemeliharaan::warnaStatus($program->status) }}">
                    {{ $program->status }}
                </span>
                <span class="text-xs text-gray-500">
                    Periode: {{ $program->tanggal_mulai?->format('d M Y') ?? '-' }}
                    @if ($program->tanggal_selesai)
                        &ndash; {{ $program->tanggal_selesai->format('d M Y') }}
                    @endif
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.program.edit', $program) }}"
               class="rounded-lg border border-brand-600 px-4 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">
                Ubah Program
            </a>
            <form method="POST" action="{{ route('admin.program.destroy', $program) }}"
                  onsubmit="return confirm('Hapus program &quot;{{ addslashes($program->nama_program) }}&quot;?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Kolom kiri: detail program --}}
        <section class="space-y-4 rounded-lg border border-gray-200 bg-white p-5 lg:col-span-2">
            <h2 class="text-lg font-semibold text-gray-900">Informasi Program</h2>

            <div class="text-sm">
                <div class="text-gray-500">Deskripsi</div>
                <p class="mt-1 whitespace-pre-line text-gray-900">{{ $program->deskripsi }}</p>
            </div>

            <dl class="grid gap-x-6 gap-y-4 border-t border-gray-100 pt-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-gray-500">Unit Penanganan</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">{{ $program->unit?->nama_unit ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Fasilitas Kota</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">{{ $program->fasilitas?->nama_fasilitas ?? 'Semua fasilitas / umum' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Kelurahan</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">{{ $program->wilayah?->nama_wilayah ?? 'Seluruh wilayah' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Kecamatan</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">{{ $program->wilayah?->induk?->nama_wilayah ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Tanggal Mulai</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">{{ $program->tanggal_mulai?->format('d M Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Tanggal Selesai</dt>
                    <dd class="mt-0.5 font-medium text-gray-900">{{ $program->tanggal_selesai?->format('d M Y') ?? 'Belum ditentukan' }}</dd>
                </div>
            </dl>
        </section>

        {{-- Kolom kanan: metadata --}}
        <aside class="space-y-4">
            <div class="rounded-lg border border-gray-200 bg-white p-5 text-sm">
                <h2 class="text-base font-semibold text-gray-900">Metadata</h2>
                <dl class="mt-3 space-y-3">
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Models\ProgramPemeliharaan::warnaStatus($program->status) }}">
                                {{ $program->status }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Dibuat Oleh</dt>
                        <dd class="font-medium text-gray-900">{{ $program->admin?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Dibuat Pada</dt>
                        <dd class="font-medium text-gray-900">{{ $program->created_at?->format('d M Y H:i') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Diperbarui Pada</dt>
                        <dd class="font-medium text-gray-900">{{ $program->updated_at?->format('d M Y H:i') ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </aside>
    </div>
@endsection
