@props([
    'position' => 'top-right',
])

@php
    $positionClasses = match ($position) {
        'top-left' => 'top-4 left-4 items-start',
        'bottom-right' => 'bottom-4 right-4 items-end',
        'bottom-left' => 'bottom-4 left-4 items-start',
        default => 'top-4 right-4 items-end',
    };
@endphp

<div
    x-data="{
        showHistory: false,
        get store() {
            return window.Alpine?.store?.('notifications') || null;
        },
        get items() {
            return this.store?.items || [];
        },
        get history() {
            return this.store?.history || [];
        },
        dismiss(id) {
            this.store?.dismiss?.(id);
        },
        clearHistory() {
            this.store?.clearHistory?.();
        },
        toggleHistory() {
            this.showHistory = !this.showHistory;
        },
        typeLabel(type) {
            return ({ info: 'Info', success: 'Sukses', error: 'Error' })[type] || 'Info';
        },
        typeClasses(type) {
            const map = {
                info: 'border-[var(--color-primary,var(--color-border,currentColor))]',
                success: 'border-[var(--color-success,var(--color-primary,var(--color-border,currentColor)))]',
                error: 'border-[var(--color-danger,var(--color-primary,var(--color-border,currentColor)))]',
            };
            return map[type] || map.info;
        },
        typeDotClasses(type) {
            const map = {
                info: 'bg-[var(--color-primary,currentColor)]',
                success: 'bg-[var(--color-success,var(--color-primary,currentColor))]',
                error: 'bg-[var(--color-danger,var(--color-primary,currentColor))]',
            };
            return map[type] || map.info;
        }
    }"
    {{ $attributes->class([
        'pointer-events-none fixed z-[var(--z-notification,130)] flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-3',
        $positionClasses,
    ]) }}
    aria-live="polite"
    aria-label="Notifikasi"
>
    {{-- History toggle / mini center --}}
    <div class="pointer-events-auto flex w-full justify-end">
        <button
            type="button"
            @click="toggleHistory()"
            class="inline-flex items-center gap-2 rounded-[var(--radius-md,0.625rem)] border border-[var(--color-border,currentColor)] bg-[color-mix(in_srgb,var(--color-surface,Canvas)_92%,transparent)] px-3 py-2 text-xs text-[var(--color-text,CanvasText)] shadow-[var(--shadow-soft,0_8px_24px_color-mix(in_srgb,currentColor_12%,transparent))] backdrop-blur-[var(--notification-blur,12px)] transition hover:bg-[var(--color-surface-2,var(--color-surface,Canvas))] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--color-primary,currentColor)]"
            :aria-expanded="showHistory.toString()"
            aria-controls="notification-history-panel"
            title="Riwayat notifikasi"
        >
            <span class="inline-block h-2 w-2 rounded-full bg-[var(--color-primary,currentColor)]" aria-hidden="true"></span>
            <span>Notifikasi</span>
            <span class="rounded-[var(--radius-sm,0.375rem)] border border-[var(--color-border,currentColor)] px-1.5 py-0.5 text-[10px] text-[var(--color-muted,currentColor)]" x-text="history.length"></span>
        </button>
    </div>

    {{-- History panel (optional) --}}
    <div
        x-show="showHistory"
        x-cloak
        id="notification-history-panel"
        x-transition:enter="transition ease-out duration-180"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
        class="pointer-events-auto overflow-hidden rounded-[var(--radius-window,var(--radius-lg,1rem))] border border-[var(--color-border,currentColor)] bg-[color-mix(in_srgb,var(--color-surface,Canvas)_95%,transparent)] text-[var(--color-text,CanvasText)] shadow-[var(--shadow-window,0_20px_50px_color-mix(in_srgb,currentColor_18%,transparent))] backdrop-blur-[var(--notification-blur,12px)]"
    >
        <div class="flex items-center justify-between gap-3 border-b border-[var(--color-border,currentColor)] px-4 py-3">
            <div>
                <p class="text-sm font-semibold">Riwayat</p>
                <p class="text-[11px] text-[var(--color-muted,currentColor)]">Notifikasi terbaru</p>
            </div>
            <button
                type="button"
                @click="clearHistory()"
                class="rounded-[var(--radius-sm,0.375rem)] border border-[var(--color-border,currentColor)] px-2 py-1 text-[11px] text-[var(--color-muted,currentColor)] transition hover:bg-[var(--color-surface-2,var(--color-surface,Canvas))] hover:text-[var(--color-text,CanvasText)]"
            >
                Bersihkan
            </button>
        </div>
        <div class="max-h-64 overflow-y-auto p-2">
            <template x-if="history.length === 0">
                <p class="px-2 py-6 text-center text-xs text-[var(--color-muted,currentColor)]">Belum ada notifikasi.</p>
            </template>
            <ul class="space-y-2">
                <template x-for="item in history" :key="'history-' + item.id">
                    <li class="rounded-[var(--radius-md,0.75rem)] border border-[var(--color-border,currentColor)] bg-[var(--color-surface-2,var(--color-surface,Canvas))] px-3 py-2">
                        <div class="flex items-start gap-2">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full" :class="typeDotClasses(item.type)" aria-hidden="true"></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-xs font-medium" x-text="item.title"></p>
                                    <span class="shrink-0 text-[10px] text-[var(--color-muted,currentColor)]" x-text="item.createdAt || ''"></span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-[var(--color-muted,currentColor)]" x-text="item.body" x-show="item.body"></p>
                            </div>
                        </div>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    {{-- Toast stack --}}
    <div class="pointer-events-none flex w-full flex-col gap-2">
        <template x-for="item in items" :key="item.id">
            <div
                x-show="!item.leaving"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2 scale-[0.96]"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-[0.96]"
                class="pointer-events-auto w-full overflow-hidden rounded-[var(--radius-md,0.875rem)] border bg-[color-mix(in_srgb,var(--color-surface,Canvas)_95%,transparent)] text-[var(--color-text,CanvasText)] shadow-[var(--shadow-soft,0_12px_30px_color-mix(in_srgb,currentColor_14%,transparent))] backdrop-blur-[var(--notification-blur,12px)]"
                :class="typeClasses(item.type)"
                role="status"
            >
                <div class="flex items-start gap-3 p-3">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 shrink-0 rounded-full" :class="typeDotClasses(item.type)" aria-hidden="true"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-semibold leading-5" x-text="item.title"></p>
                            <span class="shrink-0 rounded-[var(--radius-sm,0.375rem)] border border-[var(--color-border,currentColor)] px-1.5 py-0.5 text-[10px] text-[var(--color-muted,currentColor)]" x-text="typeLabel(item.type)"></span>
                        </div>
                        <p class="mt-1 text-xs leading-5 text-[var(--color-muted,currentColor)]" x-show="item.body" x-text="item.body"></p>
                    </div>
                    <button
                        type="button"
                        @click="dismiss(item.id)"
                        class="shrink-0 rounded-[var(--radius-sm,0.375rem)] border border-transparent px-1.5 py-0.5 text-[11px] text-[var(--color-muted,currentColor)] transition hover:border-[var(--color-border,currentColor)] hover:bg-[var(--color-surface-2,var(--color-surface,Canvas))] hover:text-[var(--color-text,CanvasText)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--color-primary,currentColor)]"
                        aria-label="Tutup notifikasi"
                        title="Tutup"
                    >
                        âœ•
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
