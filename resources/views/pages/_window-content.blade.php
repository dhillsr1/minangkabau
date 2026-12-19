{{-- Standalone/desktop wrapper milik Orang 4.
     - Buka langsung via URL: dibungkus layout desktop (Orang 1) bila ada, fallback ke shell sederhana.
     - Dimuat sebagai isi window (?partial=1 / AJAX): controller mengembalikan partial pages/<page> saja. --}}
@php
    $pageTitle = $title ?? ($settings['site_name'] ?? 'Minangkabau');
    $hasDesktopLayout = view()->exists('components.layouts.desktop');
@endphp

@if ($hasDesktopLayout)
    <x-layouts.desktop :title="$pageTitle">
        <div class="content-shell" style="height:100%; overflow:auto; padding: var(--space-6, 24px);">
            <div class="page-card" style="max-width: 980px; margin: 0 auto;">
                @include('pages._styles')
                @include('pages.' . $pageId)
            </div>
        </div>
    </x-layouts.desktop>
@else
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        /* Fallback mandiri bila token tema Orang 1 belum ada. */
        :root {
            --color-bg: #1a1b26;
            --color-surface: #24283b;
            --color-surface-2: #2f3549;
            --color-fg: #c0caf5;
            --color-muted: #9aa5ce;
            --color-accent: #7aa2f7;
            --color-accent-2: #9ece6a;
            --color-border: #3b4261;
            --color-danger: #f7768e;
            --radius: 10px;
            --font-sans: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            --font-mono: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: var(--color-bg); color: var(--color-fg); font-family: var(--font-sans); line-height: 1.6; }
        a { color: var(--color-accent); }
        .standalone-shell { max-width: 960px; margin: 0 auto; padding: 24px 16px 48px; }
        .standalone-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; padding: 12px 16px; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius); font-family: var(--font-mono); font-size: 13px; }
        .standalone-brand { color: var(--color-accent); font-weight: 700; text-decoration: none; }
        .standalone-nav { display: flex; flex-wrap: wrap; gap: 10px 14px; }
        .standalone-nav a { color: var(--color-muted); text-decoration: none; }
        .standalone-nav a:hover { color: var(--color-fg); }
        .page-card { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius); padding: 20px; }
    </style>
</head>
<body>
    <div class="standalone-shell">
        <header class="standalone-top">
            <a class="standalone-brand" href="{{ route('home') }}">minangkabau ~</a>
            <nav class="standalone-nav" aria-label="Navigasi">
                <a href="{{ route('home') }}">home</a>
                <a href="{{ route('about') }}">adat</a>
                <a href="{{ route('destinations.index') }}">wisata</a>
                <a href="{{ route('culinary.index') }}">kuliner</a>
                <a href="{{ route('contact') }}">kontak</a>
            </nav>
        </header>
        <main class="page-card">
            @include('pages._styles')
            @include('pages.' . $pageId)
        </main>
    </div>
</body>
</html>
@endif
