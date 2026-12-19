@include('pages._styles')
<div class="content-page content-culinary">
    <header class="content-header">
        <p class="content-kicker">ranah minang / kuliner</p>
        <h1 class="content-title">Kuliner Khas</h1>
        <p class="content-tagline">Rasa yang kaya rempah, warisan Ranah Minang.</p>
    </header>

    <section class="content-section">
        <div class="card-grid">
            @forelse ($culinaries as $culinary)
                <article class="mini-card">
                    <p class="mini-card-label">kuliner</p>
                    <h3 class="mini-card-title">{{ $culinary->name }}</h3>
                    <p class="mini-card-body">{{ \Illuminate\Support\Str::limit($culinary->description, 120) }}</p>
                    <a class="mini-card-link" href="{{ route('culinary.show', $culinary) }}">detail -&gt;</a>
                </article>
            @empty
                <p class="muted">Belum ada data kuliner.</p>
            @endforelse
        </div>
    </section>
</div>

