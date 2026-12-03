@props([
    'id' => 'modal-konfirmasi-hapus',
    'judul' => 'Konfirmasi Hapus',
])

<dialog id="{{ $id }}" closedby="any" aria-labelledby="{{ $id }}-judul"
        class="m-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-0 text-left shadow-xl">
    <div class="p-6">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-200">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <h2 id="{{ $id }}-judul" class="text-base font-semibold text-gray-900">{{ $judul }}</h2>
                    <p class="mt-1.5 text-sm text-gray-600">
                        Apakah Anda yakin ingin menghapus <strong data-nama-item class="font-semibold text-gray-900"></strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <button type="button" data-tutup-dialog aria-label="Tutup dialog"
                    class="cursor-pointer rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                </svg>
            </button>
        </div>
    </div>

    <form method="POST" data-form-hapus class="flex items-center justify-end gap-2 border-t border-gray-100 bg-gray-50 px-6 py-3.5">
        @csrf
        @method('DELETE')
        <button type="button" data-tutup-dialog autofocus
                class="cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
            Batal
        </button>
        <button type="submit"
                class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
            Ya, Hapus
        </button>
    </form>
</dialog>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-modal-hapus]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const dialog = document.getElementById(btn.dataset.modalHapus);
                    if (!dialog) return;

                    const form = dialog.querySelector('[data-form-hapus]');
                    const namaEl = dialog.querySelector('[data-nama-item]');

                    if (form) form.action = btn.dataset.hapusUrl;
                    if (namaEl) namaEl.textContent = btn.dataset.hapusNama;

                    dialog.showModal();
                });
            });

            document.querySelectorAll('dialog').forEach((dialog) => {
                dialog.querySelectorAll('[data-tutup-dialog]').forEach((btn) => {
                    btn.addEventListener('click', () => dialog.close());
                });

                if (!('closedBy' in HTMLDialogElement.prototype)) {
                    const outside = (e) => {
                        const r = dialog.getBoundingClientRect();
                        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
                    };
                    let pressedOutside = false;
                    dialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
                    dialog.addEventListener('pointerup', (e) => {
                        if (pressedOutside && outside(e)) dialog.close();
                    });
                }
            });
        });
    </script>
@endonce
