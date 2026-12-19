<div class="content-page content-home">
    <header class="content-header">
        <p class="content-kicker">ranah minang / home</p>
        <h1 class="content-title">{{ $settings['site_name'] ?? 'Minangkabau' }}</h1>
        <p class="content-tagline">{{ $settings['tagline'] ?? '' }}</p>
    </header>

    <section class="content-section terminal-block">
        <p class="terminal-line"><span class="prompt">$</span> cat selamat_datang.txt</p>
        <p class="content-body">{{ $settings['home_intro'] ?? '' }}</p>
    </section>

    <section class="content-section">
        <div class="section-head">
            <h2 class="section-title">Wisata pilihan</h2>
            <a class="section-link" href="{{ route('destinations.index') }}">lihat semua -&gt;</a>
        </div>
        <div class="card-grid">
            @forelse ($featuredDestinations as $item)
                <article class="mini-card">
                    <p class="mini-card-label">{{ $item->location }}</p>
                    <h3 class="mini-card-title">{{ $item->name }}</h3>
                    <p class="mini-card-body">{{ \Illuminate\Support\Str::limit($item->description, 90) }}</p>
                    <a class="mini-card-link" href="{{ route('destinations.show', $item) }}">buka</a>
                </article>
            @empty
                <p class="muted">Belum ada destinasi.</p>
            @endforelse
        </div>
    </section>

    <section class="content-section">
        <div class="section-head">
            <h2 class="section-title">Kuliner khas</h2>
            <a class="section-link" href="{{ route('culinary.index') }}">lihat semua -&gt;</a>
        </div>
        <div class="card-grid">
            @forelse ($featuredCulinaries as $item)
                <article class="mini-card">
                    <p class="mini-card-label">kuliner</p>
                    <h3 class="mini-card-title">{{ $item->name }}</h3>
                    <p class="mini-card-body">{{ \Illuminate\Support\Str::limit($item->description, 90) }}</p>
                    <a class="mini-card-link" href="{{ route('culinary.show', $item) }}">buka</a>
                </article>
            @empty
                <p class="muted">Belum ada data kuliner.</p>
            @endforelse
        </div>
    </section>
</div>
