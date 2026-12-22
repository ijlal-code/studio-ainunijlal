<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Temukan alat kreatif dan koleksi model foto gratis.">
    <title>Tools | Ainun Ijlal Studio</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studio-green-v2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/studio-motion-v2.css') }}">
    <script src="{{ asset('js/studio-general-v4.js') }}" defer></script>
</head>

<body>@include('partials.studio-header')<main class="container"><a class="breadcrumb" href="{{ route('home') }}"> Kembali ke
            beranda</a>
        <header class="page-hero reveal"><span class="eyebrow pill">THE TOOLBOX / GRATIS</span>
            <h1>Alat untuk ide <em>yang bergerak.</em></h1>
            <p>Alat dan inspirasi sederhana untuk menemani proses kreatif Anda, dari menyusun feed hingga mencoba pose
                baru.</p>
        </header>
    <img class="page-banner reveal" src="{{ asset('banner/03-tools.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
        <div class="tool-catalog">
            <article class="tool-feature reveal">
                <div class="tool-visual split-visual" aria-hidden="true"><span>01 / SPLITFEED</span>
                    <div><i></i><i></i><i></i></div>
                </div>
                <div class="feature-body"><span class="kicker">INSTAGRAM &amp; TIKTOK</span>
                    <h2>SplitFeed</h2>
                    <p>Bagi satu gambar menjadi potongan yang tersambung untuk grid profil. Diproses langsung di
                        browser.</p><a class="button primary" href="{{ route('tools.splitfeed') }}">Buka SplitFeed </a>
                </div>
            </article>
            <article class="tool-feature reveal">
                <div class="tool-visual surat-visual"><span>02 / TEMPLATE SURAT</span>
                    <div class="surat-symbol" aria-hidden="true">Aa</div>
                </div>
                <div class="feature-body"><span class="kicker">DOKUMEN SIAP EDIT</span>
                    <h2>Template Surat</h2>
                    <p>Kumpulan surat dan dokumen kegiatan KKN Manyamba dalam format Word yang dapat diunduh satu per
                        satu.</p><a class="button primary" href="{{ route('tools.template-surat') }}">Buka Template
                        Surat</a>
                </div>
            </article>
            <article class="tool-feature reveal">
                <div class="tool-visual">@if ($previewUrl)
                    <img src="{{ $previewUrl }}" alt="Perbandingan model pose dan contoh foto" loading="lazy">
                    @else
                    <div class="catalog-image-placeholder" aria-hidden="true">M</div>
                    @endif<span>03 / MODEL FOTO</span></div>
                <div class="feature-body"><span class="kicker">INSPIRASI POSE</span>
                    <h2>Model Foto</h2>
                    <p>Lihat contoh penggunaannya dan unduh sketsa model pilihan Anda secara gratis.</p><a
                        class="button primary" href="{{ route('tools.model-foto') }}">Jelajahi Model Foto </a>
                </div>
            </article>
            <article class="tool-feature reveal">
                <div class="tool-visual surat-visual"><span>04 / LOGBOOK KKN</span>
                    <div class="surat-symbol" aria-hidden="true">KKN</div>
                </div>
                <div class="feature-body"><span class="kicker">CATATAN KEGIATAN KKN</span>
                    <h2>Logbook KKN</h2>
                    <p>Isi identitas dan kegiatan mingguan, lihat pratinjau, lalu unduh logbook dalam format Word atau PDF.</p>
                    <a class="button primary" href="{{ route('tools.logbook-kkn') }}">Buka Logbook KKN</a>
                </div>
            </article>
        </div>
        <div class="section">
            <div class="closing-band reveal">
                <div><span class="band-kicker">ADA YANG INGIN DIBUAT?</span>
                    <h2>Ide Anda, <em>cerita berikutnya.</em></h2>
                    <p>Mari diskusikan website atau kebutuhan digital Anda.</p>
                </div><a class="button band-button" href="{{ route('home') }}#custom">Konsultasi gratis </a>
            </div>
        </div>
    </main>@include('partials.studio-footer')</body>

</html>
