@props([
    'id' => 'window',
    'title' => 'Window',
    'url' => null,
    'w' => null,
    'h' => null,
    'x' => null,
    'y' => null,
])

{{--
  Window component (Orang 2 - Window System)
  - Uses Alpine.store('wm') contract: open/close/minimize/focus/toggle + wm:open event.
  - Bound to workspace via wm store (hidden when not on active workspace).
  - Styling uses theme CSS variables/tokens only (no hardcoded hex).
  - Mobile fallback (<768px): fullscreen, drag disabled (handled by wm store).

  Usage:
    <x-window id="about" title="About">
      ...content...
    </x-window>

  The window registers itself in wm.registry on init. It will render when present in $store.wm.windows.
--}}
<div
    x-data="{
        winId: @js($id),
        init() {
            const wm = this.$store.wm;
            if (!wm) return;
            wm.register(this.winId, {
                title: @js($title),
                url: @js($url),
                w: {{ is_numeric($w) ? (int) $w : 'null' }},
                h: {{ is_numeric($h) ? (int) $h : 'null' }},
                x: {{ is_numeric($x) ? (int) $x : 'null' }},
                y: {{ is_numeric($y) ? (int) $y : 'null' }},
            });
        },
        get wm() { return this.$store.wm; },
        get win() { return this.wm ? this.wm._find(this.winId) : null; },
        get visible() {
            if (!this.win || !this.wm) return false;
            if (this.win.minimized || this.win._closing) return false;
            if (typeof this.wm._isOnCurrentWorkspace === 'function') {
                return this.wm._isOnCurrentWorkspace(this.win);
            }
            const ws = this.$store.ws;
            const current = ws && typeof ws.current !== 'undefined' ? ws.current : 1;
            return (this.win.workspace ?? 1) === current;
        },
        get isActive() {
            return this.wm && typeof this.wm.isActive === 'function' ? this.wm.isActive(this.winId) : false;
        },
        get style() {
            if (!this.win) return '';
            return `left:${this.win.x}px;top:${this.win.y}px;width:${this.win.w}px;height:${this.win.h}px;z-index:${this.win.z};`;
        },
        onClose() { this.wm && this.wm.close(this.winId); },
        onMinimize() { this.wm && this.wm.minimize(this.winId); },
        onMaximize() { this.wm && this.wm.toggleMaximize && this.wm.toggleMaximize(this.winId); },
        onFocus() { this.wm && this.wm.focus(this.winId); },
        onDragStart(e) { this.wm && this.wm.startDrag(this.winId, e); },
        onResizeStart(e) { this.wm && this.wm.startResize(this.winId, e); },
        onTransitionEnd(e) {
            if (e.target !== e.currentTarget) return;
            if (this.win && this.win._closing && this.wm) {
                this.wm._remove(this.winId);
            }
        }
    }"
    x-show="visible"
    x-cloak
    x-on:pointerdown="onFocus()"
    x-on:keydown.escape.window="if (isActive) onClose()"
    x-transition:enter="transition duration-[var(--duration-normal,220ms)] ease-[var(--ease-standard,ease)]"
    x-transition:enter-start="origin-center opacity-0 scale-95 translate-y-2"
    x-transition:enter-end="origin-center opacity-100 scale-100 translate-y-0"
    x-transition:leave="transition duration-[var(--duration-fast,150ms)] ease-[var(--ease-standard,ease)]"
    x-transition:leave-start="origin-center opacity-100 scale-100 translate-y-0"
    x-transition:leave-end="origin-center opacity-0 scale-95 translate-y-2"
    x-bind:style="style + 'will-change:transform,opacity,left,top,width,height;'"
    x-bind:data-window-id="winId"
    x-bind:data-active="isActive ? 'true' : 'false'"
    x-on:transitionend="onTransitionEnd($event)"
    {{ $attributes->class([
        'wm-window fixed flex flex-col overflow-hidden select-none',
        'rounded-[var(--radius-window,var(--radius-lg))]',
        'border border-[var(--window-border,var(--color-border,currentColor))]',
        'bg-[var(--window-bg,var(--color-surface))]',
        'text-[var(--window-fg,var(--color-text,inherit))]',
        'shadow-[var(--window-shadow)]',
        'backdrop-blur-[var(--window-blur,16px)]',
        'backdrop-saturate-[var(--window-saturate,120%)]',
        'transition-[box-shadow,border-color] duration-[var(--duration-normal,220ms)] ease-[var(--ease-standard,ease)]',
    ]) }}
    :class="{
        'wm-window--active ring-1 ring-[var(--window-active-border,var(--color-primary,var(--color-primary,currentColor)))] shadow-[var(--window-shadow-active,var(--window-shadow,0_24px_80px_var(--window-shadow,var(--color-shadow))))]': isActive,
        'wm-window--opening': win && win._opening,
        'wm-window--closing': win && win._closing,
        '!left-0 !top-0 !w-full !h-full !rounded-none !border-0': wm && wm.isMobile
    }"
>
    {{-- Title bar --}}
    <div
        class="wm-window__titlebar flex items-center justify-between gap-3 px-3 py-2 border-b border-[var(--window-titlebar-border,var(--window-border,var(--color-border,currentColor)))] bg-[var(--window-titlebar-bg,var(--color-surface-elevated,var(--color-surface)))] cursor-default"
        :class="wm && wm.isMobile ? 'cursor-default' : 'cursor-grab active:cursor-grabbing'"
        x-on:pointerdown.self="onDragStart($event)"
        x-on:dblclick="onMaximize()"
    >
        <div class="wm-window__title flex items-center gap-2 min-w-0 pointer-events-none">
            <span class="inline-block w-2.5 h-2.5 rounded-full bg-[var(--window-accent,var(--color-primary,currentColor))] opacity-80 shrink-0"></span>
            <span
                class="truncate text-[length:var(--window-title-size,0.875rem)] font-[var(--window-title-weight,600)] tracking-[var(--window-title-tracking,0.01em)]"
                x-text="win ? win.title : @js($title)"
            ></span>
        </div>

        <div class="wm-window__controls flex items-center gap-1.5 shrink-0">
            {{-- Minimize --}}
            <button
                type="button"
                class="wm-window__btn wm-window__btn--minimize inline-flex items-center justify-center w-8 h-8 rounded-[var(--radius-control,var(--radius-md,8px))] text-[var(--window-control-fg,var(--color-text-muted,currentColor))] hover:bg-[var(--window-control-hover-bg,var(--color-surface-hover,var(--color-surface-hover,transparent)))] hover:text-[var(--window-control-hover-fg,var(--color-text,currentColor))] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--color-ring,var(--color-primary,currentColor))] transition-[background-color,color,transform] duration-[var(--duration-fast,150ms)] ease-[var(--ease-standard,ease)] active:scale-95"
                x-on:click.stop="onMinimize()"
                x-bind:title="(wm && wm.isMobile) ? 'Close' : 'Minimize'"
                x-bind:aria-label="(wm && wm.isMobile) ? 'Close window' : 'Minimize window'"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4" aria-hidden="true">
                    <path d="M3 8a.75.75 0 0 1 .75-.75h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 3 8Z" />
                </svg>
            </button>

            {{-- Maximize (desktop only, optional) --}}
            <button
                type="button"
                class="wm-window__btn wm-window__btn--maximize hidden md:inline-flex items-center justify-center w-8 h-8 rounded-[var(--radius-control,var(--radius-md,8px))] text-[var(--window-control-fg,var(--color-text-muted,currentColor))] hover:bg-[var(--window-control-hover-bg,var(--color-surface-hover,var(--color-surface-hover,transparent)))] hover:text-[var(--window-control-hover-fg,var(--color-text,currentColor))] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--color-ring,var(--color-primary,currentColor))] transition-[background-color,color,transform] duration-[var(--duration-fast,150ms)] ease-[var(--ease-standard,ease)] active:scale-95"
                x-show="wm && !wm.isMobile"
                x-on:click.stop="onMaximize()"
                title="Maximize"
                aria-label="Maximize window"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-3.5 h-3.5" aria-hidden="true">
                    <path d="M3.5 2A1.5 1.5 0 0 0 2 3.5v9A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 12.5 2h-9Zm0 1.5h9v9h-9v-9Z" />
                </svg>
            </button>

            {{-- Close --}}
            <button
                type="button"
                class="wm-window__btn wm-window__btn--close inline-flex items-center justify-center w-8 h-8 rounded-[var(--radius-control,var(--radius-md,8px))] text-[var(--window-control-fg,var(--color-text-muted,currentColor))] hover:bg-[var(--window-close-hover-bg,var(--color-danger,var(--color-surface-hover)))] hover:text-[var(--window-close-hover-fg,var(--color-danger-fg,currentColor))] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--color-ring,var(--color-primary,currentColor))] transition-[background-color,color,transform] duration-[var(--duration-fast,150ms)] ease-[var(--ease-standard,ease)] active:scale-95"
                x-on:click.stop="onClose()"
                title="Close"
                aria-label="Close window"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4" aria-hidden="true">
                    <path d="M4.28 3.22a.75.75 0 0 0-1.06 1.06L6.94 8l-3.72 3.72a.75.75 0 1 0 1.06 1.06L8 9.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L9.06 8l3.72-3.72a.75.75 0 0 0-1.06-1.06L8 6.94 4.28 3.22Z" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Content --}}
    <div class="wm-window__content flex-1 min-h-0 overflow-auto p-4 bg-[var(--window-content-bg,transparent)]">
        @if (trim($slot) !== '')
            {{ $slot }}
        @else
            <template x-if="win && win.url">
                <iframe
                    x-bind:src="win.url"
                    class="w-full h-full min-h-[12rem] rounded-[var(--radius-sm,6px)] border-0 bg-transparent"
                    title="Window content"
                    loading="lazy"
                ></iframe>
            </template>
            <template x-if="!win || !win.url">
                <div class="text-[var(--color-text-muted,currentColor)] text-sm">
                    No content.
                </div>
            </template>
        @endif
    </div>

    {{-- Resize handle (desktop only, optional) --}}
    <div
        class="wm-window__resize absolute right-0 bottom-0 w-4 h-4 cursor-nwse-resize hidden md:block"
        x-show="wm && !wm.isMobile && win && !win.maximized"
        x-on:pointerdown="onResizeStart($event)"
        aria-hidden="true"
    >
        <svg viewBox="0 0 16 16" class="w-full h-full text-[var(--window-resize-handle,var(--color-text-muted,currentColor))] opacity-50">
            <path d="M14 10v4h-4M14 6v8H6" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
    </div>
</div>

