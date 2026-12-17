<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Unduh model pose dan lihat contoh penggunaannya.">
    <title>Model Foto | Ainun Ijlal Studio</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studio-green-v2.css') }}">
    <script src="{{ asset('js/studio-general.js') }}" defer></script>
</head>

<body>@include('partials.studio-header')<main class="container"><a class="breadcrumb" href="{{ route('tools.index') }}"> Semua
            tools</a>
        <header class="page-hero reveal"><span class="eyebrow pill">MODEL FOTO / GRATIS</span>
            <h1>Inspirasi pose, <em>siap dicoba.</em></h1>
            <p>Jelajahi sketsa model, lihat perbandingan dengan contoh hasil foto jika tersedia, lalu unduh model yang
                Anda suka.</p>
        </header>
        @if ($catalogFallback)<p class="notice catalog-warning" role="status">Katalog cadangan sedang digunakan. Foto dan dokumen tetap diambil dari Cloudflare; perubahan katalog terbaru mungkin belum tampil.</p>@endif
@if ($catalogUnavailable)<p class="notice catalog-error" role="status">Katalog sementara tidak tersedia. Silakan coba lagi nanti.</p>@endif
        <section aria-label="Koleksi model foto">
            <div class="gallery-controls reveal">
                <div><span class="filter-label">KATEGORI</span>
                    <div class="filter-bar" role="group" aria-label="Kategori model foto"><button type="button"
                            data-model-category="all" aria-pressed="true" class="active">Semua</button>
                        @foreach ($collections as $collection)
                            <button type="button" data-model-category="{{ $collection['folder'] }}"
                                aria-pressed="false">{{ $collection['label'] }}</button>
                        @endforeach
                    </div>
                </div>
                <div><span class="filter-label">CONTOH FOTO</span>
                    <div class="filter-bar" role="group" aria-label="Ketersediaan contoh foto"><button type="button"
                            data-model-example="all" aria-pressed="true" class="active">Semua</button><button
                            type="button" data-model-example="yes" aria-pressed="false">Ada contoh</button><button
                            type="button" data-model-example="no" aria-pressed="false">Belum ada contoh</button></div>
                </div>
            </div>
            <p class="result-count" id="model-count" aria-live="polite">{{ count($models) }} model</p>
            <div class="model-grid">
                @forelse ($models as $model)
                    <article class="model-card reveal" data-model-card data-category="{{ $model['category'] }}"
                        data-example="{{ $model['comparison'] ? 'yes' : 'no' }}"><a class="model-image"
                            href="{{ $model['comparison_url'] ?? $model['model_url'] }}" target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Buka gambar {{ $model['id'] }} lebih besar di tab baru"><img
                                src="{{ $model['comparison_url'] ?? $model['model_url'] }}" loading="lazy"
                                decoding="async"
                                alt="{{ $model['comparison'] ? 'Perbandingan sketsa model dan contoh foto' : 'Sketsa model tanpa contoh foto' }} {{ $model['id'] }}"></a>
                        <div class="model-body"><span
                                class="kicker">{{ $model['comparison'] ? 'MODEL + CONTOH' : 'MODEL SAJA' }}</span>
                            <h2>Model {{ $model['id'] }}</h2>
                            <p>{{ $model['category_label'] }} ·
                                {{ $model['comparison'] ? 'Contoh tersedia' : 'Belum ada contoh' }}</p><a
                                class="button ghost" href="{{ route('tools.download.model', [$model['category'], $model['id']]) }}">Unduh model gratis
                            </a>
                        </div>
                    </article>
                @empty<p class="notice">{{ $catalogUnavailable ? 'Data model belum dapat dimuat.' : 'Belum ada model dalam katalog.' }}</p>
                @endforelse
            </div>
            <p class="notice" id="model-empty" hidden>Tidak ada model untuk filter ini.</p>
        </section>
    </main>@include('partials.studio-footer')</body>

</html>
