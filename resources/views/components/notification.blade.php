@props([
    'position' => 'top-right',
])

@php
    $positionClasses = match ($position) {
        'top-left' => 'top-4 left-4 items-start',
        'bottom-right' => 'bottom-4 right-4 items-end',
        'bottom-left' => 'bottom-4 left-4 items-start',
        default => 'top-[76px] right-4 items-end',
    };
@endphp

<div
    x-data="{
        showHistory: false,
        localItems: [],
        localHistory: [],
        counter: 0,
        get store() { return window.Alpine?.store?.('notifications') || null; },
        get items() {
            const s = this.store;
            return s && Array.isArray(s.items) ? s.items : this.localItems;
        },
        get history() {
            const s = this.store;
            return s && Array.isArray(s.history) ? s.history : this.localHistory;
        },
        normalize(detail = {}) {
            const type = ['info','success','error'].includes(detail.type) ? detail.type : 'info';
            const timeout = typeof detail.timeout === 'number' && detail.timeout >= 0 ? detail.timeout : 4000;
            return {
                id: ++this.counter,
                title: detail.title ?? 'Notifikasi',
                body: detail.body ?? '',
                type,
                timeout,
                createdAt: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                leaving: false,
            };
        },
        push(detail = {}) {
            // If notifications store exists, it will handle the event; avoid double-push.
            if (this.store && typeof this.store.push === 'function') return;
            const item = this.normalize(detail);
            this.localItems.push(item);
            this.localHistory.unshift({ ...item });
            if (this.localHistory.length > 50) this.localHistory.length = 50;
            if (item.timeout > 0) setTimeout(() => this.dismiss(item.id), item.timeout);
        },
        dismiss(id) {
            if (this.store && typeof this.store.dismiss === 'function') { this.store.dismiss(id); return; }
            const item = this.localItems.find((n) => n.id === id);
            if (!item || item.leaving) return;
            item.leaving = true;
            setTimeout(() => { this.localItems = this.localItems.filter((n) => n.id !== id); }, 220);
        },
        clearHistory() {
            if (this.store && typeof this.store.clearHistory === 'function') { this.store.clearHistory(); return; }
            this.localHistory = [];
        },
        toggleHistory() { this.showHistory = !this.showHistory; },
        typeLabel(type) { return ({ info: 'Info', success: 'Sukses', error: 'Error' })[type] || 'Info'; },
        typeBorder(type) {
            return ({
                info: 'border-[var(--c-border)]',
                success: 'border-[var(--color-success)]',
                error: 'border-[var(--color-lock-pink)]',
            })[type] || 'border-[var(--c-border)]';
        },
        typeDot(type) {
            return ({
                info: 'background:var(--c-accent-b)',
                success: 'background:var(--color-success)',
                error: 'background:var(--color-lock-pink)',
            })[type] || 'background:var(--c-accent-b)';
        },
        iconFor(type) {
            return ({ info: 'info', success: 'check_circle', error: 'error' })[type] || 'info';
        }
    }"
    x-init="window.addEventListener('notify', (e) => push(e?.detail || {}))"
    class="contents"
>
    {{-- Toasts (contract: listens to `notify`) --}}
    <div
        {{ $attributes->class([
            'pointer-events-none fixed z-[200] flex w-[min(360px,calc(100vw-2rem))] flex-col gap-2',
            $positionClasses,
        ]) }}
        aria-live="polite"
        aria-label="Notifikasi"
    >
        <template x-for="item in items" :key="item.id">
            <div
                x-show="!item.leaving"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.96]"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.96]"
                class="keycap-sm pointer-events-auto flex items-start gap-3 p-3"
                :class="typeBorder(item.type)"
                role="status"
            >
                <span class="icon mt-0.5 text-[20px]" :style="typeDot(item.type).replace('background:','color:')" x-text="iconFor(item.type)"></span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold leading-snug" x-text="item.title"></p>
                    <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)" x-show="item.body" x-text="item.body"></p>
                </div>
                <button
                    type="button"
                    @click="dismiss(item.id)"
                    class="keycap-btn grid h-7 w-7 shrink-0 place-items-center !rounded-[8px]"
                    aria-label="Tutup notifikasi"
                >
                    <span class="icon text-[14px]">close</span>
                </button>
            </div>
        </template>
    </div>

    {{-- Notification Center panel (project-integrated, uses notifOpen from desktop scope) --}}
    <div
        x-show="typeof notifOpen !== 'undefined' ? notifOpen : showHistory"
        x-transition:enter="transition ease-out duration-180"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-120"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="if (typeof notifOpen !== 'undefined') notifOpen = false; showHistory = false;"
        class="fixed right-3 top-[72px] z-[110] w-[min(360px,calc(100vw-1.5rem))] md:right-5"
    >
        <div class="keycap overflow-hidden">
            <div class="flex items-center justify-between gap-2 border-b-2 border-[var(--c-divider)] px-4 py-3">
                <div class="flex items-center gap-2">
                    <span class="icon icon-fill text-[20px]" style="color:var(--c-accent-b)">notifications</span>
                    <span class="text-sm font-extrabold">Notification Center</span>
                </div>
                <button @click="if (typeof notifOpen !== 'undefined') notifOpen = false; showHistory = false;" class="keycap-btn grid h-7 w-7 place-items-center !rounded-[8px]">
                    <span class="icon text-[16px]">close</span>
                </button>
            </div>

            <div class="max-h-[360px] space-y-2 overflow-auto p-3">
                {{-- Runtime notifications history (contract) --}}
                <template x-if="history.length > 0">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between px-1">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider" style="color:var(--c-ink-sub)">Riwayat</p>
                            <button type="button" @click="clearHistory()" class="text-[10px] font-bold underline" style="color:var(--c-ink-sub)">Bersihkan</button>
                        </div>
                        <template x-for="item in history.slice(0, 8)" :key="'hist-' + item.id">
                            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                                <div class="flex items-start gap-2">
                                    <span class="icon text-[18px]" :style="typeDot(item.type).replace('background:','color:')" x-text="iconFor(item.type)"></span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="text-sm font-bold" x-text="item.title"></p>
                                            <span class="text-[10px] font-semibold" style="color:var(--c-ink-sub)" x-text="item.createdAt || ''"></span>
                                        </div>
                                        <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)" x-show="item.body" x-text="item.body"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                @if(session('contact_success'))
                    <div class="rounded-[10px] border-2 border-[var(--color-success)] p-3" style="background:var(--c-surface-hover); color:var(--c-ink)">
                        <p class="text-xs font-extrabold uppercase tracking-wide">Sukses</p>
                        <p class="mt-1 text-sm font-semibold">{{ session('contact_success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-[10px] border-2 border-[var(--color-lock-pink)] p-3" style="background:var(--c-surface-hover); color:var(--c-ink)">
                        <p class="text-xs font-extrabold uppercase tracking-wide">Periksa input</p>
                        <ul class="mt-1 list-disc pl-4 text-sm font-semibold">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                    <div class="flex items-start gap-2">
                        <span class="icon text-[18px]" style="color:var(--c-accent-b)">info</span>
                        <div>
                            <p class="text-sm font-bold">Tip shortcut</p>
                            <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)">Gunakan <span class="font-extrabold">Ctrl+K</span> untuk launcher, <span class="font-extrabold">Alt+1..4</span> pindah workspace, <span class="font-extrabold">Esc</span> tutup window/modal.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                    <div class="flex items-start gap-2">
                        <span class="icon text-[18px]" style="color:var(--c-accent-a)">wallpaper</span>
                        <div>
                            <p class="text-sm font-bold">Wallpaper & Palet</p>
                            <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)">Ganti wallpaper lalu klik <span class="font-extrabold">Buat Palet</span> agar warna UI mengikuti wallpaper.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                    <div class="flex items-start gap-2">
                        <span class="icon text-[18px]" style="color:var(--c-accent-b)">map</span>
                        <div>
                            <p class="text-sm font-bold">Peta Budaya</p>
                            <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)">Buka workspace <span class="font-extrabold">Peta Budaya</span> untuk menjelajahi lokasi budaya Minangkabau.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
