@include('pages._styles')
<div class="content-page content-destinations">
    <header class="content-header">
        <p class="content-kicker">ranah minang / wisata</p>
        <h1 class="content-title">Destinasi</h1>
        <p class="content-tagline">Jelajahi tempat-tempat ikonik di Ranah Minang.</p>
    </header>

    <section class="content-section">
        <div class="card-grid">
            @forelse ($destinations as $destination)
                <article class="mini-card">
                    <p class="mini-card-label">{{ $destination->location ?? 'Sumatera Barat' }}</p>
                    <h3 class="mini-card-title">{{ $destination->name }}</h3>
                    <p class="mini-card-body">{{ \Illuminate\Support\Str::limit($destination->description, 120) }}</p>
                    <a class="mini-card-link" href="{{ route('destinations.show', $destination) }}">detail -&gt;</a>
                </article>
            @empty
                <p class="muted">Belum ada destinasi yang ditampilkan.</p>
            @endforelse
        </div>
    </section>
</div>

