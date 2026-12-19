@props([
    'items' => null,
])

@php
    $defaultItems = [
        ['id' => 'chat', 'title' => 'Chat AI', 'icon' => 'smart_toy'],
        ['id' => 'google', 'title' => 'Google', 'icon' => 'search'],
        ['id' => 'map', 'title' => 'Peta', 'icon' => 'map'],
        ['id' => 'motifs', 'title' => 'Motif', 'icon' => 'texture'],
        ['id' => 'budaya', 'title' => 'Budaya', 'icon' => 'menu_book'],
        ['id' => 'settings-app', 'title' => 'Pengaturan', 'icon' => 'settings'],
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

<footer class="absolute inset-x-0 bottom-0 z-50 px-3 pb-3 md:px-5">
    <div class="mx-auto flex max-w-[1600px] flex-wrap items-end justify-center gap-3">
        {{-- Main dock (project-integrated) --}}
        <div class="keycap flex max-w-full items-center gap-2 overflow-x-auto px-3 py-2">
            <template x-for="ws in (typeof workspaces !== 'undefined' ? workspaces : [])" :key="'dock-' + ws.id">
                <button
                    @click="typeof switchWorkspace === 'function' ? switchWorkspace(ws.id) : (window.Alpine?.store?.('ws')?.switch?.(ws.id))"
                    class="keycap-btn group relative grid h-11 w-11 place-items-center !rounded-[12px]"
                    :class="(typeof activeWorkspace !== 'undefined' && activeWorkspace === ws.id) ? '!bg-[var(--c-hover-tint)]' : ''"
                    :title="ws.name"
                >
                    <span class="icon text-[22px]" :class="(typeof activeWorkspace !== 'undefined' && activeWorkspace === ws.id) ? 'icon-fill' : ''" :style="(typeof activeWorkspace !== 'undefined' && activeWorkspace === ws.id) ? 'color:var(--c-accent-b)' : 'color:var(--c-ink)'" x-text="ws.icon"></span>
                    <span
                        class="absolute -bottom-0.5 h-1 w-4 rounded-full transition"
                        :style="(typeof activeWorkspace !== 'undefined' && activeWorkspace === ws.id) ? 'background: linear-gradient(90deg,var(--c-accent-a),var(--c-accent-b));' : 'background: transparent;'"
                    ></span>
                </button>
            </template>

            <div class="mx-1 h-8 w-[2px] rounded-full bg-[var(--c-divider)]"></div>

            <button @click="if (typeof launcherOpen !== 'undefined') { launcherOpen = !launcherOpen; } else { window.dispatchEvent(new CustomEvent('launcher:toggle')); }" class="keycap-btn grid h-11 w-11 place-items-center !rounded-[12px]" title="Launcher (Ctrl+K)">
                <span class="icon text-[22px]" style="color:var(--c-ink)">apps</span>
            </button>

            <button @click="typeof openWindow === 'function' ? (openWindow('wallpaper'), typeof switchWorkspace==='function' && switchWorkspace(1)) : window.dispatchEvent(new CustomEvent('wm:open',{detail:{id:'wallpaper'}}))" class="keycap-btn grid h-11 w-11 place-items-center !rounded-[12px]" title="Wallpaper & Palet">
                <span class="icon text-[22px]" style="color:var(--c-ink)">wallpaper</span>
            </button>
        </div>

        {{-- Minimized windows tray (desktop() scope) --}}
        <div class="keycap no-mobile hidden items-center gap-2 px-3 py-2 md:flex" x-show="typeof windows !== 'undefined' && Object.values(windows).some(w => w && w.minimized)">
            <span class="px-1 text-[10px] font-extrabold uppercase tracking-wider" style="color:var(--c-ink-sub)">Minimized</span>
            <template x-for="w in (typeof windows !== 'undefined' ? Object.values(windows).filter(w => w && w.minimized) : [])" :key="'min-' + w.id">
                <button @click="typeof openWindow === 'function' ? openWindow(w.id) : window.dispatchEvent(new CustomEvent('wm:open',{detail:{id:w.id}}))" class="chip flex items-center gap-1.5 px-2.5 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">web_asset</span>
                    <span x-text="w.title" class="max-w-[120px] truncate"></span>
                </button>
            </template>
        </div>

        {{-- Contract app dock (wm store indicators) --}}
        <div
            x-data="{
                items: @js(array_values($resolvedItems)),
                get wm() { return window.Alpine?.store?.('wm') || null; },
                get wmWindows() { const wm = this.wm; return wm && Array.isArray(wm.windows) ? wm.windows : []; },
                winFor(id) { return this.wmWindows.find((w) => w && w.id === id) || null; },
                isOpen(id) { return !!this.winFor(id); },
                isMinimized(id) { const w = this.winFor(id); return !!(w && w.minimized); },
                openApp(id) {
                    if (!id) return;
                    window.dispatchEvent(new CustomEvent('wm:open', { detail: { id } }));
                    if (typeof openWindow === 'function') { try { openWindow(id); } catch (e) {} }
                }
            }"
            class="keycap no-mobile hidden items-center gap-2 px-3 py-2 lg:flex"
            x-show="wmWindows.length > 0"
            x-cloak
        >
            <span class="px-1 text-[10px] font-extrabold uppercase tracking-wider" style="color:var(--c-ink-sub)">Apps</span>
            <template x-for="item in items" :key="'app-' + item.id">
                <button
                    @click="openApp(item.id)"
                    class="keycap-btn group relative grid h-10 w-10 place-items-center !rounded-[10px]"
                    :title="item.title || item.id"
                >
                    <span class="icon text-[20px]" style="color:var(--c-ink)" x-text="item.icon || 'apps'"></span>
                    <span
                        class="absolute -bottom-0.5 h-1 rounded-full transition-all"
                        :class="isMinimized(item.id) ? 'w-1' : (isOpen(item.id) ? 'w-4' : 'w-0')"
                        :style="isOpen(item.id) ? 'background: linear-gradient(90deg,var(--c-accent-a),var(--c-accent-b));' : 'background: transparent;'"
                    ></span>
                </button>
            </template>
        </div>
    </div>
</footer>
