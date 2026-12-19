@once
<style>
    /* Gaya konten (Orang 4). Pakai CSS variables/token dari Orang 1; tanpa hardcode hex. */
    .content-page { display: flex; flex-direction: column; gap: 20px; }
    .content-header { display: flex; flex-direction: column; gap: 6px; }
    .content-kicker {
        margin: 0;
        font-family: var(--font-mono);
        font-size: 12px;
        color: var(--color-muted);
        letter-spacing: 0.04em;
        text-transform: lowercase;
    }
    .content-title {
        margin: 0;
        font-size: 28px;
        line-height: 1.2;
        color: var(--color-fg);
    }
    .content-tagline { margin: 0; color: var(--color-muted); font-size: 15px; }
    .content-section { display: flex; flex-direction: column; gap: 12px; }
    .section-head { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .section-title { margin: 0; font-size: 16px; color: var(--color-fg); }
    .section-link {
        color: var(--color-accent);
        text-decoration: none;
        font-family: var(--font-mono);
        font-size: 13px;
    }
    .section-link:hover { text-decoration: underline; }

    .terminal-block {
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: var(--radius);
        padding: 14px 16px;
        font-family: var(--font-mono);
        font-size: 13px;
    }
    .terminal-line { margin: 0 0 10px 0; color: var(--color-muted); }
    .terminal-line:last-child { margin-bottom: 0; }
    .prompt { color: var(--color-accent-2); margin-right: 8px; }
    .content-body { margin: 0; color: var(--color-fg); font-family: var(--font-sans); font-size: 14px; }
    .content-body-long { white-space: normal; }
    .accent { color: var(--color-accent); }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
    }
    .mini-card {
        background: var(--color-surface-2);
        border: 1px solid var(--color-border);
        border-radius: var(--radius);
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }
    .mini-card-label {
        margin: 0;
        font-family: var(--font-mono);
        font-size: 11px;
        color: var(--color-muted);
        text-transform: lowercase;
    }
    .mini-card-title { margin: 0; font-size: 16px; color: var(--color-fg); }
    .mini-card-body { margin: 0; font-size: 13px; color: var(--color-muted); line-height: 1.6; }
    .mini-card-link {
        margin-top: auto;
        font-family: var(--font-mono);
        font-size: 12px;
        color: var(--color-accent);
        text-decoration: none;
    }
    .mini-card-link:hover { text-decoration: underline; }
    .muted { color: var(--color-muted); margin: 0; }

    .value-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px; }
    .value-item {
        display: flex;
        gap: 12px;
        padding: 10px 12px;
        background: var(--color-surface-2);
        border: 1px solid var(--color-border);
        border-radius: var(--radius);
    }
    .value-key { font-family: var(--font-mono); font-size: 13px; color: var(--color-accent); min-width: 220px; }
    .value-desc { font-size: 13px; color: var(--color-muted); }
    @media (max-width: 640px) {
        .value-item { flex-direction: column; gap: 4px; }
        .value-key { min-width: 0; }
    }

    .contact-form { display: flex; flex-direction: column; gap: 12px; max-width: 560px; }
    .field { display: flex; flex-direction: column; gap: 6px; }
    .field-label { font-size: 13px; color: var(--color-muted); font-family: var(--font-mono); }
    .field-input {
        background: var(--color-bg);
        color: var(--color-fg);
        border: 1px solid var(--color-border);
        border-radius: var(--radius);
        padding: 10px 12px;
        font: inherit;
        font-size: 14px;
        width: 100%;
    }
    .field-input:focus { outline: 2px solid var(--color-accent); outline-offset: 1px; }
    .field-textarea { resize: vertical; min-height: 110px; }
    .btn-primary {
        align-self: flex-start;
        background: transparent;
        color: var(--color-accent);
        border: 1px solid var(--color-accent);
        border-radius: var(--radius);
        padding: 9px 14px;
        font-family: var(--font-mono);
        font-size: 13px;
        cursor: pointer;
    }
    .btn-primary:hover { background: var(--color-surface-2); }

    .notice {
        margin: 0;
        padding: 10px 12px;
        border-radius: var(--radius);
        border: 1px solid var(--color-border);
        font-size: 13px;
    }
    .notice-success { color: var(--color-accent-2); border-color: var(--color-accent-2); background: var(--color-bg); }
    .notice-error { color: var(--color-danger); border-color: var(--color-danger); background: var(--color-bg); }
    .notice ul { margin: 6px 0 0; padding-left: 18px; }
</style>
@endonce
