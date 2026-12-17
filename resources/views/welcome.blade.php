<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Studio kreatif untuk website, tools, dan inspirasi digital dari Ainun Ijlal.">
    <meta name="google-site-verification" content="FUEDcnvmTEhIYWQindNMe8VvT7FzW7EuGecAGWEkS7w">
    <title>Ainun Ijlal Studio | Web &amp; Creative Tools</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/studio-green-v2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/studio-motion-v1.css') }}">
    <script src="{{ asset('js/studio-general-v3.js') }}" defer></script>
</head>

<body class="home-page">
    @include('partials.studio-header')
    <main>
        <section class="container hero" id="top"><span class="eyebrow pill reveal">WEB · TOOLS · DESAIN · PROMPT
                &amp; SKILLS</span>
            <h1 class="reveal reveal-up">Ruang kecil untuk<br><em>ide yang besar.</em></h1>
            <p class="reveal">Dari website hingga alat kreatif, temukan inspirasi dan solusi digital yang terasa dekat
                dengan kebutuhan Anda.</p>
            <div class="hero-actions reveal"><a class="button primary" href="#web">Jelajahi studio <span
                        aria-hidden="true"></span></a><a class="button ghost" href="{{ route('tools.index') }}">Lihat
                    tools gratis <span aria-hidden="true"></span></a></div>
            <img class="home-banner" src="{{ asset('banner/01-beranda.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
        </section>
        <div class="container">
            <div class="stats reveal">
                <div><strong>{{ count(config('portfolio')) }}</strong><span>Contoh website</span></div>
                <div><strong>3</strong><span>Tools &amp; resource</span></div>
                <div><strong>1</strong><span>Ruang untuk ide</span></div>
            </div>
        </div>
        <section class="section container" aria-labelledby="explore-title">
            <div class="section-heading reveal">
                <div><span class="kicker">TEMUKAN DI STUDIO</span>
                    <h2 id="explore-title">Mulai dari <em>mana saja.</em></h2>
                </div>
                <p>Ruang untuk menjelajah, mencoba, dan mewujudkan ide digital Anda.</p>
            </div>
            <div class="pillar-grid">
                <article class="pillar-card reveal">
                    <img class="pillar-banner" src="{{ asset('banner/02-web.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
                    <div class="pillar-body">
                        <h3>Web</h3>
                        <p>Temukan inspirasi website untuk berbagai ide dan industri.</p><a href="#web">Lihat katalog
                        </a>
                    </div>
                </article>
                <article class="pillar-card reveal">
                    <img class="pillar-banner" src="{{ asset('banner/03-tools.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
                    <div class="pillar-body">
                        <h3>Tools</h3>
                        <p>Alat sederhana dan sumber kreatif yang bisa langsung dicoba.</p><a
                            href="{{ route('tools.index') }}">Jelajahi tools </a>
                    </div>
                </article>
                <article class="pillar-card reveal" id="desain">
                    <img class="pillar-banner" src="{{ asset('banner/04-desain.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
                    <div class="pillar-body">
                        <h3>Desain</h3>
                        <p>Ruang untuk eksplorasi visual dan identitas yang berkarakter.</p><span
                            class="card-soon">Sedang disiapkan</span>
                    </div>
                </article>
                <article class="pillar-card reveal" id="prompt">
                    <img class="pillar-banner" src="{{ asset('banner/05-prompt-skills.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
                    <div class="pillar-body">
                        <h3>Prompt &amp; Skills</h3>
                        <p>Inspirasi untuk bereksperimen dan menyusun alur kreatif.</p><span class="card-soon">Sedang
                            disiapkan</span>
                    </div>
                </article>
                <article class="pillar-card reveal" id="komunitas">
                    <img class="pillar-banner" src="{{ asset('banner/06-komunitas.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
                    <div class="pillar-body">
                        <h3>Komunitas</h3>
                        <p>Tempat untuk bertukar ide dan bertumbuh bersama.</p><a href="https://discord.gg/pMJKMhDRqu" target="_blank" rel="noopener noreferrer">Gabung komunitas Discord</a>
                    </div>
                </article>
            </div>
        </section>
        <section class="section container" id="web" aria-labelledby="web-title">
            <div class="section-heading reveal">
                <div><span class="kicker">KOLEKSI WEBSITE / 01</span>
                    <h2 id="web-title">Temukan <em>inspirasi Anda.</em></h2>
                </div>
                <p>Jelajahi contoh website, lalu pilih kategori yang sesuai dengan ide Anda.</p>
            </div>
            <div class="filter-bar reveal" role="group" aria-label="Filter kategori website"><button class="active"
                    type="button" data-web-filter="all" aria-pressed="true">Semua</button><button type="button"
                    data-web-filter="creative" aria-pressed="false">Agensi &amp; Bisnis</button><button type="button"
                    data-web-filter="spaces" aria-pressed="false">Arsitektur &amp; Properti</button><button
                    type="button" data-web-filter="tech" aria-pressed="false">Teknologi &amp; AI</button><button
                    type="button" data-web-filter="finance" aria-pressed="false">Keuangan</button><button
                    type="button" data-web-filter="legal" aria-pressed="false">Hukum</button><button type="button"
                    data-web-filter="energy" aria-pressed="false">Energi</button><button type="button"
                    data-web-filter="adventure" aria-pressed="false">Olahraga</button><button type="button"
                    data-web-filter="education" aria-pressed="false">Pendidikan</button></div>
            <div class="project-grid">
                @foreach (config('portfolio') as [$name, $category, $descriptionId, $descriptionEn, $url, $image, $video])
                    <article class="project-card reveal" data-web-card="{{ $category }}"><a class="project-image"
                            href="{{ asset($url) }}" target="_blank" rel="noopener noreferrer"
                            aria-label="Buka preview {{ $name }} di tab baru"><img src="{{ asset($image) }}"
                                alt="Preview website {{ $name }}" loading="lazy" decoding="async"></a>
                        <div class="project-body"><span class="kicker">WEBSITE SHOWCASE</span>
                            <h3>{{ $name }}</h3>
                            <p>{{ $descriptionId }}</p>
                            <div class="project-links"><a href="{{ asset($url) }}" target="_blank"
                                    rel="noopener noreferrer">Lihat preview </a><a
                                    href="https://wa.me/6287716208495?text={{ rawurlencode('Halo Ainun, saya tertarik dengan model ' . $name . '. Bolehkah kita diskusi?') }}"
                                    target="_blank" rel="noopener noreferrer">Diskusikan </a></div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="catalog-more"><button class="button ghost" type="button" id="web-load-more" hidden>Lihat lebih banyak</button></div>
        </section>
        <section class="section container" id="layanan">
            <div class="section-heading reveal">
                <div><span class="kicker">LAYANAN WEBSITE</span>
                    <h2>Dibuat sesuai <em>kebutuhan Anda.</em></h2>
                </div>
                <p>Setiap ide punya kebutuhan berbeda. Pilih layanan untuk memulai percakapan.</p>
            </div>
            <div class="pillar-grid">
                @foreach (['Landing Page' => 'Untuk promosi produk, bisnis, atau acara.', 'Company Profile' => 'Perkenalkan bisnis dan layanan secara profesional.', 'Undangan Digital' => 'Hadirkan informasi acara dalam undangan interaktif.', 'Portofolio Profesional' => 'Tampilkan karya dan perjalanan profesional Anda.', 'Aplikasi Web Kustom' => 'Diskusikan sistem atau dashboard sesuai alur kerja Anda.'] as $service => $description)
                    <article class="pillar-card reveal">
                        <div class="pillar-body"><span class="kicker">LAYANAN STUDIO</span>
                            <h3>{{ $service }}</h3>
                            <p>{{ $description }}</p><a
                                href="https://wa.me/6287716208495?text={{ rawurlencode('Halo Ainun, saya ingin berkonsultasi tentang layanan ' . $service . '.') }}"
                                target="_blank" rel="noopener noreferrer">Konsultasi via WhatsApp </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
        <section class="section container" id="custom">
            <img class="custom-banner reveal" src="{{ asset('banner/11-layanan-custom.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async">
            <div class="closing-band reveal">
                <div><span class="band-kicker">PUNYA IDE LAIN?</span>
                    <h2>Mari wujudkan <em>bersama.</em></h2>
                    <p>Punya kebutuhan website atau aplikasi yang lebih spesifik? Ceritakan ide Anda, mari mulai
                        percakapannya.</p>
                </div><a class="button band-button" href="https://wa.me/6287716208495" target="_blank"
                    rel="noopener noreferrer">Konsultasi gratis </a>
            </div>
        </section>
    </main>
    <button class="back-to-top" id="back-to-top" type="button" aria-label="Kembali ke atas halaman" hidden>↑ <span>Ke atas</span></button>
    @include('partials.studio-footer')
</body>

</html>


