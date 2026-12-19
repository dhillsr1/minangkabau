@include('pages._styles')
<div class="content-page content-contact">
    <header class="content-header">
        <p class="content-kicker">ranah minang / kontak</p>
        <h1 class="content-title">Kontak</h1>
        <p class="content-tagline">Kirim salam atau pesan tentang Ranah Minang.</p>
    </header>

    <section class="content-section terminal-block">
        <p class="terminal-line"><span class="prompt">$</span> echo $KONTAK</p>
        <p class="content-body">Email: <span class="accent">{{ $settings['contact_email'] ?? '-' }}</span></p>
        <p class="content-body">Lokasi: <span class="accent">{{ $settings['contact_location'] ?? '-' }}</span></p>
    </section>

    <section class="content-section">
        <h2 class="section-title">Kirim pesan</h2>

        @if (session('contact_sent'))
            <p class="notice notice-success" role="status">Pesan terkirim. Terima kasih!</p>
        @endif

        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <p>Periksa kembali input:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <label class="field">
                <span class="field-label">Nama</span>
                <input class="field-input" type="text" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
            </label>
            <label class="field">
                <span class="field-label">Email</span>
                <input class="field-input" type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
            </label>
            <label class="field">
                <span class="field-label">Pesan</span>
                <textarea class="field-input field-textarea" name="message" rows="4" required maxlength="2000">{{ old('message') }}</textarea>
            </label>
            <button class="btn-primary" type="submit">kirim -&gt;</button>
        </form>
    </section>
</div>

