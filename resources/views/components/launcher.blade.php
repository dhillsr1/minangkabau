@props([
    'items' => null,
])

@php
    $defaultItems = [
        ['id' => 'about', 'title' => 'Tentang', 'description' => 'Profil dan informasi proyek', 'icon' => 'info', 'keywords' => ['about', 'profil', 'info']],
        ['id' => 'rumah-gadang', 'title' => 'Rumah Gadang', 'description' => 'Arsitektur tradisional Minangkabau', 'icon' => 'home', 'keywords' => ['rumah', 'gadang', 'arsitektur']],
        ['id' => 'galeri', 'title' => 'Galeri', 'description' => 'Foto dan dokumentasi budaya', 'icon' => 'image', 'keywords' => ['galeri', 'foto', 'gambar']],
        ['id' => 'musik', 'title' => 'Musik', 'description' => 'Musik dan alat tradisional', 'icon' => 'music', 'keywords' => ['musik', 'lagu', 'tradisional']],
        ['id' => 'kuliner', 'title' => 'Kuliner', 'description' => 'Makanan khas Minangkabau', 'icon' => 'food', 'keywords' => ['kuliner', 'makanan', 'rendang']],
        ['id' => 'pengaturan', 'title' => 'Pengaturan', 'description' => 'Preferensi tampilan desktop', 'icon' => 'settings', 'keywords' => ['settings', 'pengaturan', 'tema']],
    ];

    $resolvedItems = $items;
    if (is_string($resolvedItems)) {
        $decoded = json_decode($resolvedItems, true);
        $resolvedItems = is_array($decoded) ? $decoded : $defaultItems;
    }
    if (!is_array($resolvedItems) || empty($resolvedItems)) {
        $resolvedItems = $defaultItems;
    }
@endphp

<div
    x-data="{
        open: false,
        query: '',
        activeIndex: 0,
        items: @js(array_values($resolvedItems)),
        init() {
            // Expose launcher state for shortcuts.js (without touching other files).
            if (window.Alpine && !Alpine.store('launcher')) {
                Alpine.store('launcher', {
                    open: false,
                    toggle() { window.dispatchEvent(new CustomEvent('launcher:toggle')); },
                    close() {
                        if (this.open) window.dispatchEvent(new CustomEvent('launcher:toggle'));
                    },
                });
            }
            this.syncStore();

            this._onToggle = () => this.toggle();
            window.addEventListener('launcher:toggle', this._onToggle);
        },
        destroy() {
            window.removeEventListener('launcher:toggle', this._onToggle);
        },
        syncStore() {
            const store = window.Alpine?.store?.('launcher');
            if (store) store.open = this.open;
        },
        get filtered() {
            const q = this.query.trim().toLowerCase();
            if (!q) return this.items;
            return this.items.filter((item) => {
                const hay = [
                    item.id || '',
                    item.title || '',
                    item.description || '',
                    ...(Array.isArray(item.keywords) ? item.keywords : []),
                ].join(' ').toLowerCase();
                return hay.includes(q);
            });
        },
        toggle() {
            this.open ? this.close() : this.show();
        },
        show() {
            this.open = true;
            this.query = '';
            this.activeIndex = 0;
            this.syncStore();
            this.$nextTick(() => this.$refs.search?.focus());
        },
        close() {
            this.open = false;
            this.syncStore();
        },
        openItem(item) {
            if (!item || !item.id) return;
            window.dispatchEvent(new CustomEvent('wm:open', { detail: { id: item.id } }));
            this.close();
        },
        move(delta) {
            const list = this.filtered;
            if (!list.length) {
                this.activeIndex = 0;
                return;
            }
            const next = this.activeIndex + delta;
            if (next < 0) this.activeIndex = list.length - 1;
            else if (next >= list.length) this.activeIndex = 0;
            else this.activeIndex = next;
            this.$nextTick(() => {
                const el = this.$refs.list?.querySelector('[data-active=\'true\']');
                el?.scrollIntoView({ block: 'nearest' });
            });
        },
        onInput() {
            this.activeIndex = 0;
        },
        onKeydown(e) {
            if (!this.open) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); this.move(1); return; }
            if (e.key === 'ArrowUp') { e.preventDefault(); this.move(-1); return; }
            if (e.key === 'Enter') {
                e.preventDefault();
                const item = this.filtered[this.activeIndex];
                if (item) this.openItem(item);
                return;
            }
            // Esc is owned by shortcuts.js (global contract) to avoid double handling.
        },
        iconFor(item) {
            const map = {
                info: 'i',
                home: 'H',
                image: 'G',
                music: 'M',
                food: 'F',
                settings: 'S',
                app: 'A',
            };
            return map[item?.icon] || (item?.title || '?').slice(0, 1).toUpperCase();
        }
    }"
    x-on:keydown.window="onKeydown($event)"
    data-launcher-root
    :data-open="open ? 'true' : 'false'"
    class="relative z-[var(--z-launcher,120)]"
    aria-label="Application launcher"
    {{ $attributes }}
>
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 flex items-start justify-center p-4 pt-[12vh] sm:pt-[16vh]"
        role="dialog"
        aria-modal="true"
        :aria-hidden="(!open).toString()"
    >
        {{-- Backdrop --}}
        <div
            class="absolute inset-0 bg-[var(--color-overlay,var(--color-surface))] opacity-70"
            @click="close()"
            aria-hidden="true"
        ></div>

        {{-- Panel --}}
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-[0.98]"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-[0.98]"
            class="relative w-full max-w-[min(42rem,calc(100vw-2rem))] overflow-hidden rounded-[var(--radius-window,var(--radius-lg,1rem))] border border-[var(--color-border,currentColor)] bg-[var(--color-surface,Canvas)] text-[var(--color-text,CanvasText)] shadow-[var(--shadow-window,0_24px_80px_color-mix(in_srgb,currentColor_20%,transparent))]"
            @click.outside="close()"
        >
            {{-- Search header --}}
            <div class="flex items-center gap-3 border-b border-[var(--color-border,currentColor)] bg-[var(--color-surface-2,var(--color-surface,Canvas))] px-4 py-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[var(--radius-md,0.625rem)] border border-[var(--color-border,currentColor)] bg-[var(--color-surface,Canvas)] text-[var(--color-muted,currentColor)]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5"></circle>
                        <path d="m16.2 16.2 3.3 3.3"></path>
                    </svg>
                </span>
                <input
                    x-ref="search"
                    x-model="query"
                    @input="onInput()"
                    type="text"
                    class="min-w-0 flex-1 bg-transparent text-[0.95rem] text-[var(--color-text,CanvasText)] placeholder:text-[var(--color-muted,currentColor)] outline-none"
                    placeholder="Cari aplikasi atau halaman..."
                    autocomplete="off"
                    spellcheck="false"
                    aria-label="Cari aplikasi"
                />
                <kbd class="hidden items-center rounded-[var(--radius-sm,0.375rem)] border border-[var(--color-border,currentColor)] bg-[var(--color-surface,Canvas)] px-2 py-1 text-[10px] font-medium tracking-wide text-[var(--color-muted,currentColor)] sm:inline-flex">Esc</kbd>
            </div>

            {{-- Results --}}
            <div class="max-h-[min(60vh,28rem)] overflow-y-auto p-2" x-ref="list">
                <template x-if="filtered.length === 0">
                    <div class="px-4 py-10 text-center">
                        <p class="text-sm font-medium text-[var(--color-text,CanvasText)]">Tidak ada hasil</p>
                        <p class="mt-1 text-xs text-[var(--color-muted,currentColor)]">Coba kata kunci lain.</p>
                    </div>
                </template>

                <ul class="space-y-1" role="listbox" aria-label="Hasil aplikasi">
                    <template x-for="(item, index) in filtered" :key="item.id || index">
                        <li>
                            <button
                                type="button"
                                role="option"
                                :aria-selected="(activeIndex === index).toString()"
                                :data-active="activeIndex === index ? 'true' : 'false'"
                                @mouseenter="activeIndex = index"
                                @focus="activeIndex = index"
                                @click="openItem(item)"
                                class="group flex w-full items-center gap-3 rounded-[var(--radius-md,0.75rem)] border px-3 py-2.5 text-left transition duration-150"
                                :class="activeIndex === index
                                    ? 'border-[var(--color-primary,var(--color-border,currentColor))] bg-[var(--color-primary-soft,var(--color-surface-2,var(--color-surface,Canvas)))] text-[var(--color-text,CanvasText)]'
                                    : 'border-transparent bg-transparent text-[var(--color-text,CanvasText)] hover:bg-[var(--color-surface-2,var(--color-surface,Canvas))]'"
                            >
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[var(--radius-md,0.75rem)] border border-[var(--color-border,currentColor)] bg-[var(--color-surface,Canvas)] text-sm font-semibold text-[var(--color-primary,var(--color-text,CanvasText))]"
                                    x-text="iconFor(item)"
                                    aria-hidden="true"
                                ></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-medium" x-text="item.title || item.id"></span>
                                    <span class="block truncate text-xs text-[var(--color-muted,currentColor)]" x-text="item.description || 'Buka aplikasi'"></span>
                                </span>
                                <span class="hidden items-center gap-1 text-[10px] text-[var(--color-muted,currentColor)] sm:flex" x-show="activeIndex === index">
                                    <span class="rounded border border-[var(--color-border,currentColor)] px-1.5 py-0.5">Enter</span>
                                </span>
                            </button>
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Footer hint --}}
            <div class="flex items-center justify-between gap-3 border-t border-[var(--color-border,currentColor)] bg-[var(--color-surface-2,var(--color-surface,Canvas))] px-4 py-2 text-[11px] text-[var(--color-muted,currentColor)]">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1"><kbd class="rounded border border-[var(--color-border,currentColor)] px-1 py-0.5">↑</kbd><kbd class="rounded border border-[var(--color-border,currentColor)] px-1 py-0.5">↓</kbd> navigasi</span>
                    <span class="inline-flex items-center gap-1"><kbd class="rounded border border-[var(--color-border,currentColor)] px-1 py-0.5">Enter</kbd> buka</span>
                </div>
                <span x-text="filtered.length + ' item'"></span>
            </div>
        </div>
    </div>
</div>
