<div class="workspace-switcher" aria-label="Workspace switcher">
    <div class="workspace-list" role="group" aria-label="Pilih workspace">
        @for ($i = 1; $i <= 9; $i++)
            <button
                type="button"
                class="workspace-btn"
                x-bind:class="{ 'is-active': $store.ws && $store.ws.current === {{ $i }} }"
                x-on:click="$store.ws && $store.ws.switch({{ $i }})"
                x-bind:aria-pressed="$store.ws && $store.ws.current === {{ $i }} ? 'true' : 'false'"
                aria-label="Workspace {{ $i }}"
                title="Workspace {{ $i }}"
            >
                <span class="workspace-btn-label">{{ $i }}</span>
            </button>
        @endfor
    </div>
</div>

<style>
    .workspace-switcher {
        display: inline-flex;
        align-items: center;
    }

    .workspace-list {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px;
        border-radius: var(--radius-md);
        background: rgba(15, 24, 36, 0.28);
        border: 1px solid rgba(220, 234, 246, 0.08);
    }

    .workspace-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        color: var(--color-text-muted);
        font-size: var(--text-xs);
        font-weight: 600;
        transition: color var(--dur-fast) var(--ease-out),
            background-color var(--dur-fast) var(--ease-out),
            transform var(--dur-fast) var(--ease-out),
            box-shadow var(--dur-fast) var(--ease-out);
    }

    .workspace-btn:hover {
        color: var(--color-text);
        background: rgba(220, 234, 246, 0.08);
        transform: translateY(-1px);
    }

    .workspace-btn:active {
        transform: translateY(1px);
    }

    .workspace-btn.is-active {
        color: var(--color-text-inverse);
        background: var(--color-accent);
        box-shadow: 0 2px 0 rgba(15, 24, 36, 0.35), 0 0 0 1px rgba(168, 232, 220, 0.3);
    }

    .workspace-btn.is-active .workspace-btn-label {
        transform: scale(1.02);
    }

    .workspace-btn-label {
        position: relative;
        z-index: 1;
        line-height: 1;
        transition: transform var(--dur-fast) var(--ease-out);
    }

    @media (max-width: 700px) {
        .workspace-btn {
            width: 24px;
            height: 24px;
            font-size: 11px;
        }
    }
</style>
