<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Minangkabau Desktop' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="desktop-shell" x-data>
        <div class="desktop-wallpaper" aria-hidden="true">
            <img src="{{ asset('wallpapers/default.svg') }}" alt="" class="desktop-wallpaper-image">
        </div>

        <div class="desktop-layer">
            <header class="desktop-topbar-slot">
                <x-topbar />
            </header>

            <main class="desktop-main" id="desktop-main">
                {{ $slot }}
            </main>

            <div class="desktop-dock-slot">
                <x-dock />
            </div>
        </div>

        <x-launcher />
        <x-notification />
    </div>

    <style>
        .desktop-shell {
            position: relative;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            background: var(--color-bg);
        }

        .desktop-wallpaper {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .desktop-wallpaper-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .desktop-layer {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: var(--space-3);
            gap: var(--space-3);
        }

        .desktop-topbar-slot {
            flex: 0 0 auto;
        }

        .desktop-main {
            position: relative;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
            border-radius: var(--radius-lg);
        }

        .desktop-dock-slot {
            flex: 0 0 auto;
            display: flex;
            justify-content: center;
            padding-bottom: var(--space-1);
        }

        @media (max-width: 767px) {
            .desktop-layer {
                padding: var(--space-2);
                gap: var(--space-2);
            }
        }
    </style>
</body>
</html>
