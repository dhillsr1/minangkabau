@include('pages._styles')
<div class="content-page content-about">
    <header class="content-header">
        <p class="content-kicker">ranah minang / adat</p>
        <h1 class="content-title">{{ $settings['about_title'] ?? 'Tentang Minangkabau' }}</h1>
    </header>

    <section class="content-section terminal-block">
        <p class="terminal-line"><span class="prompt">$</span> cat adat.txt</p>
        <div class="content-body content-body-long">
            {!! nl2br(e($settings['about_body'] ?? '')) !!}
        </div>
    </section>

    <section class="content-section">
        <h2 class="section-title">Nilai utama</h2>
        <ul class="value-list">
            <li class="value-item"><span class="value-key">Adat basandi syarak</span><span class="value-desc">Adat bersendikan syariat.</span></li>
            <li class="value-item"><span class="value-key">Syarak basandi Kitabullah</span><span class="value-desc">Syariat bersendikan Al-Qur'an.</span></li>
            <li class="value-item"><span class="value-key">Merantau</span><span class="value-desc">Tradisi mencari ilmu dan pengalaman ke perantauan.</span></li>
            <li class="value-item"><span class="value-key">Rumah Gadang</span><span class="value-desc">Arsitektur dan pusat kehidupan matrilineal.</span></li>
        </ul>
    </section>
</div>

