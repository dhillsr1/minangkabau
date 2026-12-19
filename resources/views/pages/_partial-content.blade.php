{{-- Partial wrapper milik Orang 4.
     Dipakai saat dimuat sebagai ISI WINDOW (?partial=1 / AJAX / X-Partial: 1).
     Mengembalikan dokumen HTML minimal (tanpa shell desktop) agar bisa di-load
     via iframe (src=url?partial=1) oleh <x-window> milik Orang 2, atau via fetch. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base target="_top">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        /* Fallback token bila CSS tema belum termuat di konteks iframe. */
        :root {
            --color-bg: #1a1b26; --color-surface: #24283b; --color-surface-2: #2f3549;
            --color-fg: #c0caf5; --color-muted: #9aa5ce; --color-accent: #7aa2f7;
            --color-accent-2: #9ece6a; --color-border: #3b4261; --color-danger: #f7768e;
            --radius: 10px;
            --font-sans: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            --font-mono: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 16px; background: transparent; color: var(--color-fg); font-family: var(--font-sans); line-height: 1.6; }
        a { color: var(--color-accent); }
    </style>
</head>
<body>
    @include('pages._styles')
    @include('pages.' . $pageId)
</body>
</html>
