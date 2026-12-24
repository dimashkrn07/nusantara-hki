@props([
    'action',
    'title' => 'Hapus data ini?',
    'message' => 'Data yang dihapus tidak dapat dikembalikan. Pastikan Anda telah yakin sebelum melanjutkan.',
    'label' => 'Hapus',
])

<div x-data="{ open: false }" class="inline-flex">
    <button
        type="button"
        @click="open = true"
        class="inline-flex items-center justify-center min-h-9 px-3 py-1.5 rounded-lg border border-status-ditolak-bg bg-status-ditolak-bg text-status-ditolak-text hover:bg-red-200 font-display text-xs sm:text-sm font-semibold transition-colors"
    >
        {{ $label }}
    </button>

    <div x-show="open" x-cloak class="fixed inset-0 z-[55] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus">
        <div class="fixed inset-0 bg-deep-navy/60" @click="open = false" aria-hidden="true"></div>
        <div class="relative w-full max-w-md rounded-xl bg-surface border border-border-subtle shadow-xl p-5 sm:p-6">
            <h3 class="font-display text-lg font-bold text-deep-navy">{{ $title }}</h3>
            <p class="mt-2 text-sm text-ink-muted leading-relaxed">{{ $message }}</p>
            <div class="mt-5 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <button type="button" @click="open = false" class="btn-secondary">
                    Batal
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger w-full sm:w-auto min-h-11 px-4">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
