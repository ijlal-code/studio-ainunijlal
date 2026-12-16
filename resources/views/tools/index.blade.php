<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tools | Ainun Ijlal Studio</title>
    <meta name="description" content="Alat dan inspirasi kreatif gratis dari Ainun Ijlal Studio.">
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tool-shell.css') }}">
</head>

<body>
    <header class="tool-nav">
        <div class="tool-nav-inner"><a class="tool-brand" href="{{ route('home') }}"><img src="{{ asset('logo.png') }}"
                    alt=""><span>Ainun Ijlal<b>.</b> <small>STUDIO</small></span></a>
            <nav class="tool-nav-links" aria-label="Navigasi utama"><a href="{{ route('home') }}#katalog">Katalog
                    Web</a><a href="{{ route('tools.index') }}">Tools</a><a href="{{ route('home') }}#custom">Kontak</a>
            </nav>
        </div>
    </header>
    <main class="tool-page"><a class="tool-breadcrumb" href="{{ route('home') }}">← Kembali ke beranda</a>
        <div class="tool-hero"><span class="tool-eyebrow">THE TOOLBOX / KOLEKSI GRATIS</span>
            <h1>Alat untuk ide<br><em>yang terus bergerak.</em></h1>
            <p>Dari menyusun feed hingga mencari inspirasi pose, temukan sumber praktis untuk proses kreatif Anda.</p>
        </div>
        <div class="tool-grid">
            <article class="tool-card">
                <div class="tool-card-media" aria-hidden="true"><i></i><i></i><i></i></div>
                <div class="tool-card-body"><span class="tool-eyebrow">01 / INSTAGRAM TOOL</span>
                    <h2>SplitFeed</h2>
                    <p>Potong satu gambar menjadi beberapa postingan yang tersambung di grid Instagram.</p><a
                        class="tool-action" href="{{ route('tools.splitfeed') }}">Buka SplitFeed →</a>
                </div>
            </article>
            <article class="tool-card">
                <div class="tool-card-media"><img src="{{ asset('model-foto/3_Foto_Perbandingan/001.jpg') }}"
                        alt="Perbandingan sketsa model dengan contoh foto"></div>
                <div class="tool-card-body"><span class="tool-eyebrow">02 / FOTO RESOURCE</span>
                    <h2>Model Foto</h2>
                    <p>Jelajahi model pose, lihat perbandingannya, dan unduh model pilihan secara gratis.</p><a
                        class="tool-action" href="{{ route('tools.model-foto') }}">Jelajahi Model Foto →</a>
                </div>
            </article>
        </div>
    </main>
    <footer class="tool-footer">Ainun Ijlal Studio · Alat untuk ide yang terus tumbuh.</footer>
</body>

</html>

