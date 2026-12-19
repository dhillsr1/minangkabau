@include('pages._styles')
<div class="content-page content-destination-show">
    <header class="content-header">
        <p class="content-kicker">ranah minang / wisata / {{ $destination->slug }}</p>
        <h1 class="content-title">{{ $destination->name }}</h1>
        <p class="content-tagline">{{ $destination->location ?? 'Sumatera Barat' }}</p>
    </header>

    <section class="content-section terminal-block">
        <p class="terminal-line"><span class="prompt">$</span> cat {{ $destination->slug }}.md</p>
        <div class="content-body content-body-long">{!! nl2br(e($destination->description ?? '')) !!}</div>
    </section>

    <p><a class="section-link" href="{{ route('destinations.index') }}">&lt;- kembali ke daftar wisata</a></p>
</div>

