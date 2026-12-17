<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Lihat contoh model foto, salin prompt, dan unduh sketsa gratis.">
    <title>Model Foto | Ainun Ijlal Studio</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studio-green-v2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/studio-motion-v2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/model-gallery-v1.css') }}">
    <script src="{{ asset('js/studio-general-v4.js') }}" defer></script>
    <script src="{{ asset('js/model-gallery-v2.js') }}" defer></script>
</head>
<body>
@include('partials.studio-header')
<main class="container">
    <a class="breadcrumb" href="{{ route('tools.index') }}">Semua tools</a>
    <header class="page-hero reveal">
        <span class="eyebrow pill">MODEL FOTO / GRATIS</span>
        <h1>Inspirasi pose, <em>siap dicoba.</em></h1>
        <p>Pilih model untuk melihat detail, salin prompt, dan unduh sketsa gratis.</p>
    </header>
    <img class="page-banner reveal" src="{{ asset('banner/10-model-foto.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
    @if ($catalogFallback)
        <p class="notice catalog-warning" role="status">Katalog cadangan sedang digunakan. Foto dan dokumen tetap diambil dari Cloudflare; perubahan katalog terbaru mungkin belum tampil.</p>
    @endif
    @if ($catalogUnavailable)
        <p class="notice catalog-error" role="status">Katalog sementara tidak tersedia. Silakan coba lagi nanti.</p>
    @endif
    <section id="koleksi" aria-label="Koleksi model foto">
        @if ($models->total())
            <p class="result-count">Menampilkan {{ $models->firstItem() }}–{{ $models->lastItem() }} dari {{ $models->total() }} model</p>
        @endif
        <div class="model-grid">
            @forelse ($models as $model)
                <article class="model-card reveal">
                    <a class="model-image model-detail-link" href="{{ $model['comparison_url'] ?? $model['model_url'] }}"
                        target="_blank" rel="noopener noreferrer" aria-label="Lihat detail model {{ $model['id'] }}"
                        data-open-model data-id="{{ $model['id'] }}"
                        data-image="{{ $model['comparison_url'] ?? $model['model_url'] }}"
                        data-model="{{ $model['model_url'] }}"
                        data-comparison="{{ $model['comparison'] ? '1' : '0' }}"
                        data-download="{{ route('tools.download.model', [$model['category'], $model['id']]) }}">
                        <img src="{{ $model['comparison_url'] ?? $model['model_url'] }}" loading="lazy" decoding="async"
                            alt="{{ $model['comparison'] ? 'Perbandingan sketsa dan hasil foto' : 'Sketsa model foto' }} {{ $model['id'] }}">
                    </a>
                    <div class="model-body">
                        <span class="kicker">{{ $model['comparison'] ? 'MODEL + CONTOH' : 'MODEL FOTO' }}</span>
                        <h2>Model {{ $model['id'] }}</h2>
                        <button class="button primary model-detail-button" type="button" data-model-button hidden>Lihat detail prompt</button>
                        <a class="button ghost" href="{{ route('tools.download.model', [$model['category'], $model['id']]) }}">Unduh model gratis</a>
                    </div>
                </article>
            @empty
                <p class="notice">{{ $catalogUnavailable ? 'Data model belum dapat dimuat.' : 'Belum ada model dalam katalog.' }}</p>
            @endforelse
        </div>
        @if ($models->hasPages())
            <nav class="model-pagination" aria-label="Halaman model foto">
                @if ($models->onFirstPage())<span class="page-link disabled" aria-disabled="true">← Sebelumnya</span>
                @else<a class="page-link" href="{{ $models->previousPageUrl() }}#koleksi">← Sebelumnya</a>@endif
                @php
                    $current = $models->currentPage();
                    $last = $models->lastPage();
                    $pages = array_values(array_unique(array_filter([1, $current - 1, $current, $current + 1, $last], fn ($p) => $p >= 1 && $p <= $last)));
                    sort($pages);
                    $previous = 0;
                @endphp
                @foreach ($pages as $page)
                    @if ($previous && $page > $previous + 1)<span class="page-dots" aria-hidden="true">…</span>@endif
                    @if ($page === $current)<span class="page-link current" aria-current="page">{{ $page }}</span>
                    @else<a class="page-link" href="{{ $models->url($page) }}#koleksi" aria-label="Halaman {{ $page }}">{{ $page }}</a>@endif
                    @php $previous = $page; @endphp
                @endforeach
                @if ($models->hasMorePages())<a class="page-link" href="{{ $models->nextPageUrl() }}#koleksi">Berikutnya</a>
                @else<span class="page-link disabled" aria-disabled="true">Berikutnya</span>@endif
            </nav>
        @endif
    </section>
</main>
<dialog class="model-dialog" id="model-dialog" aria-labelledby="model-dialog-title" aria-describedby="model-prompt">
    <div class="model-dialog-inner">
        <header class="model-dialog-head"><div><span class="kicker">DETAIL MODEL FOTO</span><h2 id="model-dialog-title">Detail model</h2></div><button class="dialog-close" type="button" data-close-model aria-label="Kembali ke daftar model">← Kembali</button></header>
        <div class="model-dialog-layout">
            <div class="model-dialog-image"><img id="model-dialog-image" alt=""></div>
            <div class="model-dialog-content"><span class="kicker">PROMPT</span>
                <p id="model-prompt">ikuti referensi gaya sketsa yang saya berikan ke foto saya dengan buat agar struktur muka tetap sama.</p>
                <button class="button ghost" type="button" id="copy-model-prompt">Salin prompt</button>
                <p class="copy-status" id="model-copy-status" aria-live="polite"></p>
                <a class="button primary" id="model-download" href="#">Unduh model gratis</a>
                <a class="model-sketch-link" id="model-sketch" href="#" target="_blank" rel="noopener noreferrer">Lihat sketsa model</a>
            </div>
        </div>
    </div>
</dialog>
@include('partials.studio-footer')
</body>
</html>
