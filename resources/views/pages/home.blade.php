<x-layouts.desktop title="Minangkabau Desktop">
    <div class="desktop-workspace" x-data>
        <div class="workspace-stage">
            <template x-for="n in 9" :key="n">
                <section
                    class="workspace-panel"
                    x-show="$store.ws && $store.ws.current === n"
                    x-transition:enter="workspace-enter"
                    x-transition:enter-start="workspace-enter-start"
                    x-transition:enter-end="workspace-enter-end"
                    x-transition:leave="workspace-leave"
                    x-transition:leave-start="workspace-leave-start"
                    x-transition:leave-end="workspace-leave-end"
                >
                    <div class="demo-window">
                        <div class="demo-window-header">
                            <div class="demo-window-title">
                                <span class="icon-symbol" aria-hidden="true">home</span>
                                <span>Workspace <span x-text="n"></span></span>
                            </div>
                            <div class="demo-window-controls" aria-hidden="true">
                                <span class="demo-dot"></span>
                                <span class="demo-dot"></span>
                                <span class="demo-dot"></span>
                            </div>
                        </div>
                        <div class="demo-window-body">
                            <p class="demo-eyebrow">Fondasi desktop siap</p>
                            <h1 class="demo-title">Minangkabau Desktop Environment</h1>
                            <p class="demo-text">
                                Ini halaman dummy untuk menguji layout. Topbar, wallpaper, workspace switcher,
                                dan store Alpine sudah terpasang. Konten window asli akan dikerjakan oleh tim lain.
                            </p>
                            <div class="demo-meta">
                                <span class="demo-chip">Workspace aktif: <strong x-text="n"></strong></span>
                                <span class="demo-chip demo-chip-alt">Layout: desktop.blade.php</span>
                            </div>
                        </div>
                    </div>
                </section>
            </template>
        </div>
    </div>

    <style>
        .desktop-workspace {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .workspace-stage {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .workspace-panel {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            padding: var(--space-6);
        }

        .workspace-enter {
            transition: opacity var(--dur-med) var(--ease-out), transform var(--dur-med) var(--ease-out);
        }
        .workspace-enter-start {
            opacity: 0;
            transform: translateX(16px) scale(0.99);
        }
        .workspace-enter-end {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
        .workspace-leave {
            transition: opacity var(--dur-base) var(--ease-in), transform var(--dur-base) var(--ease-in);
        }
        .workspace-leave-start {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
        .workspace-leave-end {
            opacity: 0;
            transform: translateX(-16px) scale(0.99);
        }

        .demo-window {
            width: min(720px, 100%);
            background: var(--color-surface);
            border: 1px solid var(--color-border-dark);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-window), inset 0 1px 0 rgba(220, 234, 246, 0.08);
            overflow: hidden;
        }

        .demo-window-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-3);
            padding: 12px 14px;
            background: linear-gradient(180deg, #2f425c 0%, #283a52 100%);
            border-bottom: 1px solid var(--color-border-dark);
        }

        .demo-window-title {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            font-size: var(--text-sm);
            font-weight: 600;
            color: var(--color-text);
        }

        .demo-window-title .icon-symbol {
            font-size: 18px;
            color: var(--color-accent);
        }

        .demo-window-controls {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .demo-dot {
            width: 12px;
            height: 12px;
            border-radius: var(--radius-full);
            background: var(--color-surface-alt);
            border: 1px solid var(--color-border-dark);
            box-shadow: inset 0 1px 0 rgba(220, 234, 246, 0.15);
        }

        .demo-window-body {
            padding: var(--space-6);
        }

        .demo-eyebrow {
            margin: 0 0 var(--space-2);
            font-size: var(--text-xs);
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--color-accent);
        }

        .demo-title {
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2rem);
            line-height: 1.2;
            color: var(--color-text);
        }

        .demo-text {
            margin: var(--space-4) 0 0;
            max-width: 56ch;
            color: var(--color-text-muted);
            font-size: var(--text-base);
        }

        .demo-meta {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-2);
            margin-top: var(--space-5);
        }

        .demo-chip {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: var(--radius-sm);
            background: rgba(125, 217, 200, 0.12);
            border: 1px solid rgba(125, 217, 200, 0.24);
            color: var(--color-accent-soft);
            font-size: var(--text-xs);
        }

        .demo-chip-alt {
            background: rgba(220, 234, 246, 0.06);
            border-color: rgba(220, 234, 246, 0.12);
            color: var(--color-text-muted);
        }

        @media (max-width: 767px) {
            .workspace-panel {
                padding: var(--space-3);
            }
            .demo-window-body {
                padding: var(--space-4);
            }
        }
    </style>
</x-layouts.desktop>
