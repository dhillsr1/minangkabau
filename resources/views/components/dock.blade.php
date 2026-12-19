@props([
    'items' => null,
])

@php
    $defaultItems = [
        ['id' => 'about', 'title' => 'Tentang', 'icon' => 'info'],
        ['id' => 'rumah-gadang', 'title' => 'Rumah Gadang', 'icon' => 'home'],
        ['id' => 'galeri', 'title' => 'Galeri', 'icon' => 'image'],
        ['id' => 'musik', 'title' => 'Musik', 'icon' => 'music'],
        ['id' => 'kuliner', 'title' => 'Kuliner', 'icon' => 'food'],
        ['id' => 'pengaturan', 'title' => 'Pengaturan', 'icon' => 'settings'],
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

<nav
    x-data="{
        items: @js(array_values($resolvedItems)),
        get wm() {
            return window.Alpine?.store?.('wm') || null;
        },
        get windows() {
            const wm = this.wm;
            return wm && Array.isArray(wm.windows) ? wm.windows : [];
        },
        winFor(id) {
            return this.windows.find((w) => w && w.id === id) || null;
        },
        isOpen(id) {
            return !!this.winFor(id);
        },
        isMinimized(id) {
            const win = this.winFor(id);
            return !!(win && win.minimized);
        },
        isActive(id) {
            const wm = this.wm;
            if (!wm) return false;
            if (typeof wm.isActive === 'function') return wm.isActive(id);
            const win = this.winFor(id);
            if (!win || win.minimized) return false;
            const top = this.windows
                .filter((w) => !w.minimized)
                .reduce((a, b) => ((a?.z ?? 0) >= (b?.z ?? 0) ? a : b), null);
            return top?.id === id;
        },
        openApp(id) {
            if (!id) return;
            window.dispatchEvent(new CustomEvent('wm:open', { detail: { id } }));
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
    {{ $attributes->class([
        'fixed bottom-4 left-1/2 z-[var(--z-dock,90)] -translate-x-1/2',
        'max-w-[calc(100vw-1.5rem)]',
    ]) }}
    aria-label="Dock aplikasi"
>
    <div class="flex items-end gap-2 rounded-[var(--radius-window,var(--radius-lg,1rem))] border border-[var(--color-border,currentColor)] bg-[color-mix(in_srgb,var(--color-surface,Canvas)_92%,transparent)] px-3 py-2 shadow-[var(--shadow-dock,var(--shadow-window,0_16px_40px_color-mix(in_srgb,currentColor_18%,transparent)))] backdrop-blur-[var(--dock-blur,14px)]">
        <template x-for="item in items" :key="item.id">
            <div class="group relative flex flex-col items-center">
                <button
                    type="button"
                    @click="openApp(item.id)"
                    class="relative flex h-11 w-11 items-center justify-center rounded-[var(--radius-md,0.75rem)] border transition duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--color-primary,currentColor)]"
                    :class="isActive(item.id)
                        ? 'border-[var(--color-primary,var(--color-border,currentColor))] bg-[var(--color-primary-soft,var(--color-surface-2,var(--color-surface,Canvas)))] text-[var(--color-primary,var(--color-text,CanvasText))]'
                        : 'border-[var(--color-border,currentColor)] bg-[var(--color-surface-2,var(--color-surface,Canvas))] text-[var(--color-text,CanvasText)] hover:-translate-y-0.5 hover:border-[var(--color-primary,var(--color-border,currentColor))]'"
                    :aria-label="item.title || item.id"
                    :title="item.title || item.id"
                >
                    <span class="text-sm font-semibold" x-text="iconFor(item)" aria-hidden="true"></span>
                </button>

                {{-- Tooltip --}}
                <span class="pointer-events-none absolute -top-9 hidden whitespace-nowrap rounded-[var(--radius-sm,0.375rem)] border border-[var(--color-border,currentColor)] bg-[var(--color-surface,Canvas)] px-2 py-1 text-[10px] text-[var(--color-text,CanvasText)] shadow-sm group-hover:block group-focus-within:block" x-text="item.title || item.id"></span>

                {{-- Running / minimized indicator --}}
                <span class="mt-1 flex h-1.5 items-center justify-center">
                    <span
                        x-show="isOpen(item.id)"
                        x-cloak
                        class="inline-block rounded-full transition-all duration-150"
                        :class="isMinimized(item.id)
                            ? 'h-1.5 w-1.5 bg-[var(--color-muted,currentColor)] opacity-70'
                            : 'h-1.5 w-3 bg-[var(--color-primary,var(--color-text,CanvasText))]'"
                        :title="isMinimized(item.id) ? 'Minimized' : 'Terbuka'"
                    ></span>
                </span>
            </div>
        </template>
    </div>
</nav>
