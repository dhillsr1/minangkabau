@include('pages._styles')
<div class="content-page content-culinary-show">
    <header class="content-header">
        <p class="content-kicker">ranah minang / kuliner / {{ $culinary->slug }}</p>
        <h1 class="content-title">{{ $culinary->name }}</h1>
    </header>

    <section class="content-section terminal-block">
        <p class="terminal-line"><span class="prompt">$</span> cat {{ $culinary->slug }}.md</p>
        <div class="content-body content-body-long">{!! nl2br(e($culinary->description ?? '')) !!}</div>
    </section>

    <p><a class="section-link" href="{{ route('culinary.index') }}">&lt;- kembali ke daftar kuliner</a></p>
</div>

