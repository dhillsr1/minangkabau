<nav class="topbar glass-panel" aria-label="Desktop topbar">
    <div class="topbar-left">
        <div class="topbar-brand">
            <span class="icon-symbol" aria-hidden="true">grid_view</span>
            <span class="topbar-brand-label">minangkabau</span>
        </div>
        <div class="topbar-divider" aria-hidden="true"></div>
        <x-workspace-switcher />
    </div>

    <div class="topbar-center">
        <div class="topbar-clock"
             x-data="topbarClock()"
             x-init="start()"
             x-text="label"
             aria-label="Jam saat ini">
            00:00
        </div>
    </div>

    <div class="topbar-right">
        <div class="topbar-tray" aria-label="Status">
            <span class="tray-item" title="Jaringan">
                <span class="icon-symbol" aria-hidden="true">wifi</span>
            </span>
            <span class="tray-item" title="Suara">
                <span class="icon-symbol" aria-hidden="true">volume_up</span>
            </span>
            <span class="tray-item" title="Daya">
                <span class="icon-symbol" aria-hidden="true">battery_full</span>
            </span>
        </div>
        <div class="topbar-workspace-indicator" aria-label="Workspace aktif">
            <span class="workspace-indicator-dot" aria-hidden="true"></span>
            <span class="workspace-indicator-label">ws <span x-text="$store.ws ? $store.ws.current : 1"></span></span>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('alpine:init', () => {
        if (Alpine.data('topbarClock')) return;
        Alpine.data('topbarClock', () => ({
            label: '00:00:00',
            timer: null,
            start() {
                this.tick();
                this.timer = setInterval(() => this.tick(), 1000);
            },
            tick() {
                const now = new Date();
                this.label = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                });
            },
        }));
    });
</script>

<style>
    .topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: var(--space-4);
        min-height: 44px;
        padding: 6px var(--space-4);
        border-radius: var(--radius-xl);
        color: var(--color-text);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
    }

    .topbar-left,
    .topbar-center,
    .topbar-right {
        display: flex;
        align-items: center;
        gap: var(--space-3);
        min-width: 0;
    }

    .topbar-left {
        flex: 1 1 0;
    }

    .topbar-center {
        flex: 0 0 auto;
        justify-content: center;
    }

    .topbar-right {
        flex: 1 1 0;
        justify-content: flex-end;
    }

    .topbar-brand {
        display: inline-flex;
        align-items: center;
        gap: var(--space-2);
        font-weight: 700;
        font-size: var(--text-sm);
        letter-spacing: 0.01em;
        color: var(--color-text);
        white-space: nowrap;
    }

    .topbar-brand .icon-symbol {
        color: var(--color-accent);
        font-size: 20px;
    }

    .topbar-divider {
        width: 1px;
        height: 20px;
        background: rgba(220, 234, 246, 0.18);
        flex: 0 0 auto;
    }

    .topbar-clock {
        font-family: var(--font-mono);
        font-size: var(--text-sm);
        font-weight: 500;
        color: var(--color-text);
        padding: 4px 10px;
        border-radius: var(--radius-sm);
        background: rgba(15, 24, 36, 0.28);
        border: 1px solid rgba(220, 234, 246, 0.08);
        letter-spacing: 0.02em;
        min-width: 84px;
        text-align: center;
    }

    .topbar-tray {
        display: inline-flex;
        align-items: center;
        gap: var(--space-2);
        color: var(--color-text-muted);
    }

    .tray-item {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: var(--radius-sm);
    }

    .tray-item .icon-symbol {
        font-size: 18px;
    }

    .topbar-workspace-indicator {
        display: inline-flex;
        align-items: center;
        gap: var(--space-2);
        padding: 4px 10px;
        border-radius: var(--radius-sm);
        background: rgba(125, 217, 200, 0.12);
        border: 1px solid rgba(125, 217, 200, 0.24);
        color: var(--color-accent-soft);
        font-size: var(--text-xs);
        font-weight: 600;
        white-space: nowrap;
    }

    .workspace-indicator-dot {
        width: 7px;
        height: 7px;
        border-radius: var(--radius-full);
        background: var(--color-accent);
        box-shadow: 0 0 0 3px rgba(125, 217, 200, 0.12);
    }

    @media (max-width: 900px) {
        .topbar-brand-label,
        .topbar-divider,
        .topbar-tray {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .topbar {
            padding: 6px var(--space-3);
            gap: var(--space-2);
        }
        .topbar-center {
            order: 3;
            flex: 0 0 auto;
        }
        .topbar-right {
            flex: 0 0 auto;
        }
    }
</style>
